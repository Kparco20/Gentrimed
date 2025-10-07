// Load header.html into placeholder
fetch('header.html')
    .then(response => {
        if (!response.ok) {
            throw new Error("Header file not found");
        }
        return response.text();
    })
    .then(data => {
        document.getElementById('header-container').innerHTML = data;

        // Add scroll shadow effect
        window.addEventListener('scroll', () => {
            const header = document.querySelector('header');
            if (window.scrollY > 10) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });

        // ✅ Now select elements after insertion
        const modal = document.getElementById("loginModal");
        const loginBtn = document.getElementById("admin-login-btn");
        const closeBtn = modal.querySelector(".close");

        if (loginBtn) {
            loginBtn.addEventListener("click", () => {
                modal.style.display = "flex"; // flex centers the modal
            });
        }

        if (closeBtn) {
            closeBtn.addEventListener("click", () => {
                modal.style.display = "none";
            });
        }

        window.addEventListener("click", (e) => {
            if (e.target === modal) {
                modal.style.display = "none";
            }
        });
    })
    .catch(error => console.error('Error loading header:', error));
