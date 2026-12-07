// Calcula la edad basándose en la fecha de nacimiento
function calculateAge(birthDay, birthMonth, birthYear) {
    const today = new Date();
    let age = today.getFullYear() - birthYear;
    const currentMonth = today.getMonth() + 1;
    if (currentMonth < birthMonth || (currentMonth === birthMonth && today.getDate() < birthDay)) {
        age--;
    }
    return age;
}

const ageEl = document.getElementById('age');
if (ageEl) {
    ageEl.textContent = calculateAge(17, 10, 1985);
}
