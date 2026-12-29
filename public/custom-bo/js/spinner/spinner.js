const squares = document.querySelectorAll(".square");

const gradientColors = [
    "#0033cc",
    "#0040ff",
    "#3366ff",
    "#4d88ff",
    "#4d88ff",
    "#4d88ff",
    "#3366ff",
    "#0040ff",
    "#0033cc",
];

squares.forEach((square, index) => {
    square.style.backgroundColor = gradientColors[index];
    square.style.animationDelay = `${index * 0.125}s`;
});