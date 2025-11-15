document.addEventListener("DOMContentLoaded", function () {
    // Vérification des champs du formulaire d'inscription
    document.getElementById("registerForm").addEventListener("submit", function (e) {
        let pseudo = document.getElementById("pseudo").value;
        let password = document.getElementById("password").value;
        let cin = document.getElementById("cin").value;
        let idFiscal = document.getElementById("id_fiscal").value;
        
        let testPseudo = /^[a-zA-Z]+$/;
        let testPassword = /^[a-zA-Z0-9]{7,}[#$]$/;
        let testCIN = /^[0-9]{8}$/;
        let testFiscal = /^\$[A-Z]{3}[0-9]{2}$/;
                
        if (!testPseudo.test(pseudo)) {
            alert("Le pseudo doit contenir uniquement des lettres.");
            e.preventDefault();
        }
        if (!testPassword.test(password)) {
            alert("Le mot de passe doit contenir au moins 8 caractères et finir par # ou $.");
            e.preventDefault();
        }
        if (!testCIN.test(cin)) {
            alert("Le CIN doit contenir exactement 8 chiffres.");
            e.preventDefault();
        }
        if (!testFiscal.test(idFiscal)) {
            alert("L'identifiant fiscal doit suivre le format $XXX00.");
            e.preventDefault();
        }
    });
});