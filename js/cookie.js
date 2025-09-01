
document.addEventListener("DOMContentLoaded", () => {
  const box = document.querySelector(".cookie-wrapper");
  const acceptBtn  = document.getElementById("cookie-accept");
  const declineBtn = document.getElementById("cookie-decline");
  if (!box || !acceptBtn || !declineBtn) return;

  const COOKIE_NAME = "user_cookie_consent";

  function setCookie(name, value, days) {
    const d = new Date();
    d.setTime(d.getTime() + days*24*60*60*1000);
    document.cookie = `${name}=${encodeURIComponent(value)}; expires=${d.toUTCString()}; path=/; SameSite=Lax`;
  }
  function getCookie(name) {
    const m = document.cookie.match(new RegExp("(^|; )" + name.replace(/([.$?*|{}()[\]\\/+^])/g,"\\$1") + "=([^;]*)"));
    return m ? decodeURIComponent(m[2]) : null;
  }
  function deleteCookie(name) {
    document.cookie = `${name}=; expires=Thu, 01 Jan 1970 00:00:00 GMT; path=/`;
  }

  // 🔄 Migration: if you previously stored "declined", clear it so banner can show again
  if (getCookie(COOKIE_NAME) === "declined") {
    deleteCookie(COOKIE_NAME);
  }

  // Show only if NOT accepted
  if (getCookie(COOKIE_NAME) !== "accepted") {
    box.hidden = false;
    requestAnimationFrame(() => box.classList.add("is-open"));
  }

  function closeBanner() {
    box.classList.remove("is-open");
    box.classList.add("is-closing");
    box.addEventListener("transitionend", () => {
      box.hidden = true;
      box.classList.remove("is-closing");
    }, { once: true });
  }

  acceptBtn.addEventListener("click", () => {
    setCookie(COOKIE_NAME, "accepted", 30);  // ✅ persist
    closeBanner();
  });

  declineBtn.addEventListener("click", () => {
    //don't set any cookie on decline → it will show again on reload
    closeBanner();
  });
});
