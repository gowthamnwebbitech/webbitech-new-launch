const words = ["Hello", "Welcome", "This is", "Text Typing", "Animation"];
const output = document.getElementById("output");
let wordIndex = 0;
let charIndex = 0;

function typeText() {
    if (wordIndex < words.length) {
        const word = words[wordIndex];
        output.textContent = word.slice(0, charIndex);
        charIndex++;

        if (charIndex > word.length) {
            charIndex = 0;
            wordIndex++;
            setTimeout(typeText, 1000); // Delay between words (adjust as needed)
        } else {
            setTimeout(typeText, 100); // Adjust typing speed (milliseconds)
        }
    } else {
        // Animation completed, you can add any additional logic here.
    }
}

typeText();
