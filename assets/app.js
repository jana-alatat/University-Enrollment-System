function validateStudentForm() {
    const num = document.getElementById('student_number').value.trim();
    const name = document.getElementById('full_name').value.trim();
    const email = document.getElementById('email').value.trim();

    if (!num || !name || !email) {
        alert('Please fill Student Number, Full Name and Email.');
        return false;
    }
    return true;
}
