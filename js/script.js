const bouton = document.getElementById('ajouter-ech');
const zoneDate = document.getElementById('date-ech');
bouton.addEventListener('click', function() {
    if (zoneDate.style.display === 'none') {
        zoneDate.style.display = 'block';
        bouton.setAttribute('aria-expanded', 'true');
    } else {
        zoneDate.style.display = 'none';
        bouton.setAttribute('aria-expanded', 'false');
    }});