document.addEventListener("DOMContentLoaded", () => {
    const form = document.querySelector("#registerForm");

    if (!form) return;

    const statusBox = document.querySelector("#formStatus");
    const submitButton = form.querySelector('button[type="submit"]');

    // Empêcher plusieurs soumissions simultanées
    let isSubmitting = false;

    const map = {
        nom: {
            input: "#nom",
            err: "#nomError"
        },
        prenom: {
            input: "#prenom",
            err: "#prenomError"
        },
        email: {
            input: "#email",
            err: "#emailError"
        },
        adresse: {
            input: "#adresse",
            err: "#adresseError"
        },
        password: {
            input: "#password",
            err: "#passwordError"
        },
        confirm_password: {
            input: "#confirm_password",
            err: "#confirmPasswordError"
        }
    };

    function setStatus(type, msg) {
        if (!statusBox) return;

        if (!msg) {
            statusBox.className = "alert d-none";
            statusBox.textContent = "";
            return;
        }

        statusBox.className = `alert alert-${type}`;
        statusBox.textContent = msg;
    }

    function clearFeedback() {
        Object.keys(map).forEach((k) => {
            const input = document.querySelector(map[k].input);
            const err = document.querySelector(map[k].err);

            if (!input) return;

            input.classList.remove("is-invalid", "is-valid");

            if (err) {
                err.textContent = "";
            }
        });

        setStatus(null, "");
    }

    function applyServerResult(data) {
        Object.keys(map).forEach((k) => {
            const input = document.querySelector(map[k].input);
            const err = document.querySelector(map[k].err);

            if (!input) return;

            const msg = (data.errors && data.errors[k])
                ? data.errors[k]
                : "";

            if (msg) {
                input.classList.add("is-invalid");
                input.classList.remove("is-valid");

                if (err) {
                    err.textContent = msg;
                }
            } else {
                input.classList.remove("is-invalid");
                input.classList.add("is-valid");

                if (err) {
                    err.textContent = "";
                }
            }
        });

        if (data.errors && data.errors._global) {
            setStatus("warning", data.errors._global);
        }
    }

    async function callValidate() {
        const fd = new FormData(form);

        const res = await fetch("/api/validate/register", {
            method: "POST",
            body: fd,
            headers: {
                "X-Requested-With": "XMLHttpRequest"
            }
        });

        if (!res.ok) {
            throw new Error("Erreur serveur lors de la validation.");
        }

        return res.json();
    }

    form.addEventListener("submit", async (e) => {
        e.preventDefault();

        // Si une soumission est déjà en cours, arrêter ici
        if (isSubmitting) return;

        isSubmitting = true;

        if (submitButton) {
            submitButton.disabled = true;
            submitButton.textContent = "Inscription en cours...";
        }

        clearFeedback();

        try {
            const data = await callValidate();

            applyServerResult(data);

            if (data.ok) {
                setStatus("success", "Validation OK. Envoi en cours...");

                // Soumission réelle du formulaire
                form.submit();

            } else {
                setStatus("danger", "Veuillez corriger les erreurs.");

                // Autoriser une nouvelle tentative
                isSubmitting = false;

                if (submitButton) {
                    submitButton.disabled = false;
                    submitButton.textContent = "S'inscrire";
                }
            }

        } catch (err) {
            setStatus("warning", err.message || "Une erreur est survenue.");

            // Autoriser une nouvelle tentative en cas d'erreur
            isSubmitting = false;

            if (submitButton) {
                submitButton.disabled = false;
                submitButton.textContent = "S'inscrire";
            }
        }
    });

    Object.keys(map).forEach((k) => {
        const input = document.querySelector(map[k].input);

        if (!input) return;

        input.addEventListener("blur", async () => {
            // Ne pas lancer une validation pendant la soumission
            if (isSubmitting) return;

            try {
                const data = await callValidate();

                applyServerResult(data);

            } catch (_) {
                // Les erreurs seront affichées lors de la soumission.
            }
        });
    });
});