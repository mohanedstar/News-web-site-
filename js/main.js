document.addEventListener("DOMContentLoaded", function () {
    const body = document.body;
  
    // إنشاء زر الوضع الليلي ديناميكيًا إن لم يكن موجودًا
    const toggleBtn = document.createElement("button");
    toggleBtn.id = "theme-toggle";
    toggleBtn.textContent = "🌙 الوضع الليلي";
    toggleBtn.style.position = "fixed";
    toggleBtn.style.bottom = "20px";
    toggleBtn.style.left = "20px";
    toggleBtn.style.padding = "10px";
    toggleBtn.style.zIndex = "999";
    toggleBtn.style.border = "none";
    toggleBtn.style.background = "#003366";
    toggleBtn.style.color = "white";
    toggleBtn.style.borderRadius = "5px";
    toggleBtn.style.cursor = "pointer";
    document.body.appendChild(toggleBtn);
  
    toggleBtn.addEventListener("click", () => {
      body.classList.toggle("dark-mode");
  
      toggleBtn.textContent = body.classList.contains("dark-mode")
        ? "☀️ الوضع النهاري"
        : "🌙 الوضع الليلي";
    });
  });
  