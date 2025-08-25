<?php require_once 'config.php'; ?>
<!-- Top Bar -->
<div class="top-bar-area top-bar-style-one bg-theme text-light">
    <div class="container">
        <div class="row align-center">
            <div class="col-lg-7">
                <ul class="item-flex">
                    <li>
                        <a href="tel:+4733378901">
                            <img src="assets/img/icon/6.png" alt="Icon">
                            <span id="label-phone">Phone</span>: <?= $row['phone1'] ?>
                        </a>
                    </li>
                    <li>
                        <a href="mailto:name@email.com">
                            <img src="assets/img/icon/7.png" alt="Icon">
                            <span id="label-email">Email</span>:<?= $row['email'] ?>
                        </a>
                    </li>
                </ul>
            </div>
            <div class="col-lg-5 text-end">
                <div class="item-flex">
                    <!-- Language Dropdown -->
                    <div class="dropdown">
                        <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="assets/img/icon/flag.png" alt="Flag">
                            English <i class="fas fa-angle-down"></i>
                        </button>
                        <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
                            <li><a class="dropdown-item lang-select" data-lang="en" href="#">English</a></li>
                            <li><a class="dropdown-item lang-select" data-lang="hi" href="#">हिंदी</a></li>
                        </ul>
                    </div>

                    <!-- Social Icons -->
                    <div class="social">
                        <ul>
                            <li><a href="<?= $row['link1'] ?>"><i class="fab fa-facebook-f"></i></a></li>
                            <li><a href="<?= $row['link2'] ?>"><i class="fab fa-twitter"></i></a></li>
                            <li><a href="<?= $row['link4'] ?>"><i class="fab fa-youtube"></i></a></li>
                            <li><a href="<?= $row['link3'] ?>"><i class="fab fa-instagram"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Language Switch Script -->
<script>
    const translations = {
        en: {
            phone: "Phone",
            email: "Email",
            label: "English"
        },
        hi: {
            phone: "फोन",
            email: "ईमेल",
            label: "हिंदी"
        }
    };

    document.querySelectorAll('.lang-select').forEach(item => {
        item.addEventListener('click', function (e) {
            e.preventDefault();
            const lang = this.dataset.lang;

            document.getElementById('label-phone').textContent = translations[lang].phone;
            document.getElementById('label-email').textContent = translations[lang].email;

            document.getElementById('dropdownMenuButton1').innerHTML = `
                <img src="assets/img/icon/flag.png" alt="Flag">
                ${translations[lang].label} <i class="fas fa-angle-down"></i>
            `;
        });
    });
</script>
