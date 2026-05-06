document.querySelectorAll('.btn-delete').forEach(btn => {
    btn.addEventListener('click', (e) => {
        if(!confirm("Är du säker på att du vill radera anteckningen?")) {
            e.preventDefault();
        }
    });
});

console.log("hej");