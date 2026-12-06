document.addEventListener(
    "DOMContentLoaded",
    () => {

        const dashboardCards =
            document.getElementById(
                "dashboardCards"
            );

        const moduleContainer =
            document.getElementById(
                "moduleContainer"
            );

        const profileCard =
            document.querySelector(
                '[data-module="profile"]'
            );

        const backButton =
            document.getElementById(
                "backToDashboard"
            );

        /* ==========================
           OPEN PROFILE
        ========================== */

        if(profileCard){

            profileCard.addEventListener(
                "click",
                () => {

                    dashboardCards.style.display =
                        "none";

                    moduleContainer.style.display =
                        "block";

                }
            );

        }

        /* ==========================
           BACK TO DASHBOARD
        ========================== */

        if(backButton){

            backButton.addEventListener(
                "click",
                () => {

                    moduleContainer.style.display =
                        "none";

                    dashboardCards.style.display =
                        "grid";

                }
            );

        }

    }
);