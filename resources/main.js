function obtenerNumero(id) {
    return id.replace("audio", "");
}

function cambiarImagen(numero, reproduciendo) {
    const img = document.getElementById("portada" + numero);
    if (!img) {
        return;
    }
    if (reproduciendo) {
        const nueva = Number(numero) + 10;
        img.src = img.dataset.original.replace(/imagen\d+\.jpg/i, "imagen" + nueva + ".jpg");
    } else {
        img.src = img.dataset.original;
    }
}

function restaurarOtrasPortadas(numeroActivo) {
    document.querySelectorAll("img[id^='portada']").forEach((img) => {
        const numero = img.id.replace("portada", "");
        if (numero !== String(numeroActivo)) {
            img.src = img.dataset.original;
        }
    });
}

function reproducir(id) {
    const numero = obtenerNumero(id);
    document.querySelectorAll("audio").forEach((audio) => {
        if (audio.id !== id) {
            audio.pause();
        }
    });
    restaurarOtrasPortadas(numero);
    cambiarImagen(numero, true);
    document.getElementById(id).play();
}

function pausar(id) {
    const numero = obtenerNumero(id);
    document.getElementById(id).pause();
    cambiarImagen(numero, false);
}

function reiniciar(id) {
    const numero = obtenerNumero(id);
    const audio = document.getElementById(id);
    audio.pause();
    audio.currentTime = 0;
    cambiarImagen(numero, false);
}

document.addEventListener("DOMContentLoaded", () => {
    const filterInput = document.getElementById("filter-carreras");
    const carreraCards = document.querySelectorAll(".carrera-card");
    if (filterInput) {
        filterInput.addEventListener("input", (e) => {
            const searchTerm = e.target.value.toLowerCase().trim();
            carreraCards.forEach((card) => {
                const carreraNombre = (card.getAttribute("data-nombre") || "").toLowerCase();
                card.style.display = carreraNombre.includes(searchTerm) ? "block" : "none";
            });
        });
    }

    const filterUsers = document.getElementById("filter-usuarios");
    const userCards = document.querySelectorAll(".usuario-card");
    if (filterUsers) {
        filterUsers.addEventListener("input", (e) => {
            const searchTerm = e.target.value.toLowerCase().trim();
            userCards.forEach((card) => {
                const nombre = (card.getAttribute("data-nombre") || "").toLowerCase();
                card.style.display = nombre.includes(searchTerm) ? "block" : "none";
            });
        });
    }

    const contactForm = document.getElementById("contact-form");
    const contactFeedback = document.getElementById("contact-feedback");
    if (contactForm && contactFeedback) {
        contactForm.addEventListener("submit", (e) => {
            e.preventDefault();
            const email = document.getElementById("contactEmail").value;
            contactFeedback.classList.remove("d-none");
            contactFeedback.innerHTML = "Mensaje enviado. Responderemos a " + email + ".";
            contactForm.reset();
            setTimeout(() => {
                contactFeedback.classList.add("d-none");
            }, 6000);
        });
    }
});
