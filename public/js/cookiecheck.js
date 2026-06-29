/**
 * QUELLE (Gemini Prompt):
 * "Hey Gemini hilf mir mal beim Abalo Projekt. Ich brauch einen Cookie Banner.
 * Wie setzt man die Dinger eigentlich genau? Erklär mir mal, wie ich die 30 Tage
 * Gültigkeit richtig in Millisekunden umrechne für expires .
 *
 * Bau mir ein Skript in JS mit setCookie, getCookie und einem Banner, das erst
 * erstellt wird, wenn der User noch nicht zugestimmt hat.
 */


(function() {
    const COOKIE_NAME = "abalo_cookie_consent";
    const COOKIE_VALUE = "accepted";
    const DAYS_VALID = 30;
    function setCookie(name, value, days) {
        let expires = "";
        if (days) {
            let date = new Date();
            date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
            expires = "; expires=" + date.toUTCString();
        }
        document.cookie = name + "=" + (value || "") + expires + "; path=/; SameSite=Lax";
    }

    function getCookie(name) {
        let nameEQ = name + "=";
        let ca = document.cookie.split(';');
        for (let i = 0; i < ca.length; i++) {
            let c = ca[i];
            while (c.charAt(0) === ' ') {
                c = c.substring(1);
            }
            if (c.indexOf(nameEQ) === 0) {
                return c.substring(nameEQ.length, c.length);
            }
        }
        return null;
    }

    function showBanner() {
        const banner = document.createElement('div');
        banner.id = 'cookie-banner';
        banner.innerHTML = `
            <div class="cookie-content">
                <p>
                    Wir verwenden Cookies, um Abalo noch besser zu machen.
                    Details finden Sie in unserer <a href="#">Datenschutzerklärung</a>.
                </p>
                <button id="decline-cookie" class="btn-secondary">Ablehnen</button>
                <button id="accept-cookie">Einverstanden</button>
            </div>
        `;
        document.body.appendChild(banner);



        document.getElementById('accept-cookie').addEventListener('click', function() {
            setCookie(COOKIE_NAME, COOKIE_VALUE, DAYS_VALID);
            banner.style.display = 'none'; // Banner ausblenden
            console.log("Cookie-Zustimmung gespeichert.");
        });

        document.getElementById('decline-cookie').addEventListener('click', function() {
            setCookie(COOKIE_NAME, "declined", DAYS_VALID);
            banner.remove();
        });
    }

    window.addEventListener('load', function() {
        if (!getCookie(COOKIE_NAME)) {
            showBanner();
        }
    });
})();
