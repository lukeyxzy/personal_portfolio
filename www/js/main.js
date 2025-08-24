const dropDownMenu = document.getElementById("custom_dropdownMenu");
const main_overlay = document.getElementById("main_overlay");
document
  .getElementById("custom_dropdownMenuButton")
  .addEventListener("click", () => {
    main_overlay.classList.toggle("hide");
    document.body.classList.toggle("overflow-y-hidden");
  });

main_overlay.addEventListener("click", () => {
  main_overlay.classList.toggle("hide");
  document.body.classList.toggle("overflow-y-hidden");
  dropDownMenu.classList.toggle("show");
});

// services heading custom colored

document.querySelectorAll(".customColoredHeading").forEach((el) => {
  const words = el.textContent.trim().split(/\s+/);
  const countToColor = words.length >= 3 ? 2 : 1;
  const normalWords = words.slice(0, -countToColor);
  const coloredWords = words.slice(-countToColor);

  el.innerHTML = `
      ${normalWords.join(" ")} 
      <span style="color: #7100d4;">${coloredWords.join(" ")}</span>
    `.trim();
});

// services items - animation
const items = document.querySelectorAll(".animate-item, .animate-path");
const observer = new IntersectionObserver(
  (entries) => {
    entries.forEach((entry, index) => {
      if (entry.isIntersecting) {
        if (entry.target.classList.contains("animate-item")) {
          setTimeout(() => {
            entry.target.classList.add(
              "animate__animated",
              "animate__fadeInUp"
            );
            entry.target.style.opacity = 1;
            observer.unobserve(entry.target);
          }, index * 500);
        }

        if (entry.target.classList.contains("animate-path")) {
          if (entry.target.classList.contains("delay-2s")) {
            setTimeout(() => {
              entry.target.classList.add("animate-path--draw");
              observer.unobserve(entry.target);
            }, 2000); // delay 2 sekundy
          } else {
            entry.target.classList.add("animate-path--draw");
            observer.unobserve(entry.target);
          }
        }
      }
    });
  },
  {
    threshold: 0.1,
  }
);

items.forEach((item) => observer.observe(item));

// telephone - span data

function zobrazTelefonStatus() {
  const telephoneStatus = document.getElementById("telephoneStatus");

  const pracovniDny = [1, 2, 3, 4, 5]; // pondělí až pátek
  const nyni = new Date();
  const den = nyni.getDay(); // 0–6 (0 = neděle)
  const hodina = nyni.getHours();

  const jePracovniDen = pracovniDny.includes(den);
  const jeVPracovniDobu = hodina >= 8 && hodina < 16; // od 8:00 do 15:59

  if (jePracovniDen && jeVPracovniDobu) {
    telephoneStatus.innerText = "Jsme u telefonu!";
    telephoneStatus.classList.add("text-success");
    telephoneStatus.classList.remove("text-black");
  } else {
    telephoneStatus.innerText = "Nejsme zrovna u telefonu.";
    telephoneStatus.classList.remove("text-success");
    telephoneStatus.classList.add("text-danger");
  }
}

zobrazTelefonStatus();
setInterval(zobrazTelefonStatus, 180000);
