function togglePassword() {
    const pw = document.getElementById("password");
    const icon = document.getElementById("eyeIcon");

    if (pw.type === "password") {
        pw.type = "text";
        icon.src = "eye-off.svg";
    } else {
        pw.type = "password";
        icon.src = "eye.svg";
    }
}
