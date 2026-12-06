const logoutButton = document.getElementById("logoutBtn");

if (logoutButton) {
    logoutButton.addEventListener("click", async function () {
        logoutButton.disabled = true;

        try {
            await fetch("../api/profile-logout.php", {
                method: "POST",
                credentials: "include",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({
                    loginInstanceId: sessionStorage.getItem("healthHubLoginInstanceId") || ""
                })
            });
        } catch (error) {
            console.error("Logout API Error:", error);
        }

        sessionStorage.removeItem("healthHubLoginInstanceId");
        sessionStorage.removeItem("healthHubLoginUsername");
        sessionStorage.removeItem("healthHubLoginEmail");
        sessionStorage.removeItem("healthHubLoginPassword");
        sessionStorage.removeItem("healthHubLoginProfile");

        window.location.replace("https://superadmin.livtara.in/master/index.php");
    });
}