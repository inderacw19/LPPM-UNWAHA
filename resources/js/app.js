import './bootstrap';
import './tim-pencipta.js';
import './notification';
import "animate.css";

import Alpine from 'alpinejs';
import Swal from 'sweetalert2';

window.Swal = Swal;

window.Alpine = Alpine;

Alpine.start();

/* ===============================
   COUNTER ANIMATION
================================ */

document.addEventListener("DOMContentLoaded", () => {

    const counters = document.querySelectorAll('.counter');

    counters.forEach(counter => {

        const updateCounter = () => {

            const target = +counter.getAttribute('data-target');
            const count = +counter.innerText;

            const speed = 40;
            const increment = target / speed;

            if (count < target) {

                counter.innerText = Math.ceil(count + increment);
                setTimeout(updateCounter, 30);

            } else {

                counter.innerText = target;

            }
        };

        updateCounter();

    });

});


/* ===============================
   TYPING EFFECT HERO
================================ */

document.addEventListener("DOMContentLoaded", () => {

    const text = "Selamat Datang di";
    const typingElement = document.getElementById("typing-text");

    if (!typingElement) return;

    let i = 0;

    function typeEffect() {

        if (i < text.length) {

            typingElement.innerHTML += text.charAt(i);
            i++;

            setTimeout(typeEffect, 60);
        }
    }

    typeEffect();

});