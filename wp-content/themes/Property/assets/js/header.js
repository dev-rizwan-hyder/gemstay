document.addEventListener("DOMContentLoaded", function(){
  const navbar = document.querySelector(".navbar");
  const clientBtns = document.querySelectorAll(".btn-client-dashboard");
  const offcanvasElements = document.querySelectorAll(".offcanvas");

  window.addEventListener("scroll", function(){
    if(window.scrollY > 50){
      navbar.classList.add("scrolled");
      clientBtns.forEach(btn => btn.classList.add("scrolled"));
    } else {
      navbar.classList.remove("scrolled");
      clientBtns.forEach(btn => btn.classList.remove("scrolled"));
    }
  });

  offcanvasElements.forEach(offcanvas=>{
    offcanvas.addEventListener("show.bs.offcanvas", function(){
      document.body.style.overflow="hidden";
      offcanvas.style.position="fixed";
      offcanvas.style.top=`${window.scrollY}px`;
      offcanvas.style.height="100vh";
      offcanvas.style.overflowY="auto";
    });
    offcanvas.addEventListener("hidden.bs.offcanvas", function(){
      document.body.style.overflow="";
      offcanvas.style.top="0";
      offcanvas.style.position="";
    });
  });
});



document.addEventListener("DOMContentLoaded", function() {
  const select = document.querySelector(".header-language-selector select, .header-language-selector .goog-te-combo");
  if (!select) return;

  const wrapper = document.createElement("div");
  wrapper.className = "custom-lang-dropdown";

  const current = document.createElement("div");
  current.className = "selected-lang";
  current.textContent = select.options[select.selectedIndex]?.text || "Select";

  const optionsContainer = document.createElement("div");
  optionsContainer.className = "lang-options";

  [...select.options].forEach(option => {
    const opt = document.createElement("div");
    opt.textContent = option.text;
    opt.className = "lang-option";
    opt.addEventListener("click", () => {
      select.value = option.value;
      select.dispatchEvent(new Event("change"));
      current.textContent = option.text;
      optionsContainer.classList.remove("open");
    });
    optionsContainer.appendChild(opt);
  });

  wrapper.appendChild(current);
  wrapper.appendChild(optionsContainer);
  select.style.display = "none";
  select.parentNode.insertBefore(wrapper, select);

  current.addEventListener("click", (e) => {
    e.stopPropagation();
    optionsContainer.classList.toggle("open");
  });

  document.addEventListener("click", (e) => {
    if (!wrapper.contains(e.target)) {
      optionsContainer.classList.remove("open");
    }
  });
});