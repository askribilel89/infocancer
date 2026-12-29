<?php

namespace App\Command;

use App\Helpers\GeneratePdf;
use App\Repository\ParagraphesPageRepository;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Component\Filesystem\Filesystem;

#[AsCommand(name: 'app:pdf:normalize-names', description: 'Corrige les noms des PDF de paragraphes existants')]
class NormalizePdfNamesCommand extends Command
{
    public function __construct(
        private ParagraphesPageRepository $paragraphs,
        private GeneratePdf $pdf,
        private ParameterBagInterface $params,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->addOption('apply', null, InputOption::VALUE_NONE, 'Applique les changements affichés');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $apply = $input->getOption('apply');
        $directory = $this->params->get('pdf_directory');
        $filesystem = new Filesystem();
        $count = 0;
        $skipped = 0;

        $paragraphs = $this->paragraphs->createQueryBuilder('p')
            ->where("p.file IS NOT NULL AND p.file <> ''")
            ->getQuery()
            ->toIterable();

        foreach ($paragraphs as $paragraph) {
            $oldName = $paragraph->getFile();
            $menuUrl = $paragraph->getMenu()?->getUrl();
            $newName = $this->pdf->buildFileName((string) $menuUrl, $paragraph->getTitle(), $paragraph->getId());
            if ($oldName === $newName) {
                continue;
            }

            if (!$menuUrl || strpbrk($oldName . $newName, '/\\') !== false) {
                $io->warning(sprintf('Paragraphe %d ignoré. Nom de fichier ou URL de menu invalide.', $paragraph->getId()));
                ++$skipped;
                continue;
            }

            $source = $directory . '/' . $oldName;
            $target = $directory . '/' . $newName;
            if (!is_file($source) || !is_readable($source)) {
                $io->warning(sprintf('PDF absent ou illisible pour le paragraphe %d.', $paragraph->getId()));
                ++$skipped;
                continue;
            }

            $targetExists = file_exists($target) || is_link($target);
            if ($targetExists && DIRECTORY_SEPARATOR === '\\' && strcasecmp($source, $target) === 0) {
                $io->warning(sprintf('Renommage avec changement de casse uniquement ignoré pour le paragraphe %d.', $paragraph->getId()));
                ++$skipped;
                continue;
            }

            if ($targetExists && !$this->hasSameContent($source, $target)) {
                $io->warning(sprintf('Le fichier de destination existe déjà pour le paragraphe %d.', $paragraph->getId()));
                ++$skipped;
                continue;
            }

            $io->writeln($oldName . ' → ' . $newName, OutputInterface::OUTPUT_RAW);
            if ($apply) {
                // Keep the old file available until the new name is saved.
                if (!$targetExists) {
                    $filesystem->copy($source, $target);
                }
                $paragraph->setFile($newName);
                $this->paragraphs->save($paragraph, true);
                $filesystem->remove($source);
            }
            ++$count;
        }

        $io->writeln(sprintf($apply ? '%d PDF corrigé(s).' : 'Aperçu : %d PDF à corriger.', $count));

        return $skipped > 0 ? Command::FAILURE : Command::SUCCESS;
    }

    private function hasSameContent(string $source, string $target): bool
    {
        if (is_link($target) || !is_file($target) || !is_readable($target)) {
            return false;
        }

        $sourceHash = hash_file('sha256', $source);

        return $sourceHash !== false && $sourceHash === hash_file('sha256', $target);
    }
}
