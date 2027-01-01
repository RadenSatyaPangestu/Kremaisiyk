// 1. ASTRONOMICAL COUNTDOWN INSIDE THE CELESTIAL ORB
        // ---------------------------------------------------------
        const festivalTargetDate = new Date("2027-01-12T09:00:00+07:00").getTime();
        function updateCountdown() {
            const now = new Date().getTime();
            const diff = festivalTargetDate - now;

            if (diff > 0) {
                const d = Math.floor(diff / (1000 * 60 * 60 * 24));
                const h = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const m = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
                const s = Math.floor((diff % (1000 * 60)) / 1000);

                document.getElementById("days").innerText = String(d).padStart(2, '0');
                document.getElementById("hours").innerText = String(h).padStart(2, '0');
                document.getElementById("minutes").innerText = String(m).padStart(2, '0');
                document.getElementById("seconds").innerText = String(s).padStart(2, '0');
            } else {
                document.getElementById("days").innerText = "00";
                document.getElementById("hours").innerText = "00";
                document.getElementById("minutes").innerText = "00";
                document.getElementById("seconds").innerText = "00";
            }
        }
        setInterval(updateCountdown, 1000);
        updateCountdown();

        // ---------------------------------------------------------
