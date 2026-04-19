const inputs = document.querySelectorAll(".login-box input");
inputs.forEach(input => {
    input.addEventListener("focus", () => {
        input.style.boxShadow = "0 0 20px #FFD700, 0 0 30px #1E90FF";
    });
    input.addEventListener("blur", () => {
        input.style.boxShadow = "none";
    });
});