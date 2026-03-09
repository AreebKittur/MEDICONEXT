  document.addEventListener("DOMContentLoaded", function () {
  const dropdownTriggers = document.querySelectorAll('.dropdown > a');

  dropdownTriggers.forEach(function (dropdownTrigger) {
    dropdownTrigger.addEventListener("click", function (e) {
      e.preventDefault(); // Prevent the default anchor behavior

      // Close any other open dropdowns
      dropdownTriggers.forEach(trigger => {
        if (trigger !== this) {
          trigger.nextElementSibling.classList.remove("show");
          trigger.classList.remove("active");
          trigger.setAttribute("aria-expanded", "false");
        }
      });

      // Toggle the current dropdown
      const dropdownContent = this.nextElementSibling;
      dropdownContent.classList.toggle("show");
      this.classList.toggle("active");

      // Update the ARIA attribute for accessibility
      const expanded = this.getAttribute("aria-expanded") === "true";
      this.setAttribute("aria-expanded", !expanded);
    });
  });

  // Mobile navigation toggling
  const menuIcon = document.querySelector(".menu-icon");
  const navMenu = document.querySelector("nav ul");
  if (menuIcon) {
    menuIcon.addEventListener("click", () => {
      navMenu.classList.toggle("show");
    });
  }
});
 