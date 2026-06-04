AOS.init({ once: true })
// new WOW().init();
$(document).ready(function () {
    var url = window.location.pathname;
    var filename = url.substring(url.lastIndexOf('/') + 1);
    if (filename == "") {
        filename = "index.php"
    }
    $(".header-main .nav-item .nav-link").removeClass("active");
    $(`.header-main .nav-item .nav-link[href="${filename}"]`).first().addClass("active")
});

$(window).scroll(function (e) {
    var scroll = $(window).scrollTop();
    if (scroll >= 100) {
        $("header").addClass("scroll");
    } else {
        $("header").removeClass("scroll");
    }
});

$("#banner-slider-home").owlCarousel({
    loop: true,
    margin: 10,
    nav: false,
    autoplay: true,
    autoplayTimeout: 8000,
    mouseDrag: false,
    dots: false,
    autoplayHoverPause: false,
    animateOut: 'fadeOut',
    navText: ['<i class="fa-solid fa-chevron-left"></i>', '<i class="fa-solid fa-chevron-right"></i>'],
    items: 1,
})
$("#events-slider").owlCarousel({
    loop: true,
    margin: 10,
    nav: true,
    autoplay: true,
    autoplayTimeout: 5000,
    autoplayHoverPause: true,
    dots: false,
    navText: ['<i class="fa-solid fa-chevron-left"></i>', '<i class="fa-solid fa-chevron-right"></i>'],
    items: 1,
})
$("#coach-slider").owlCarousel({
    margin: 30,
    loop: true,
    nav: false,
    dots: true,
    autoplay: true,
    autoplayTimeout: 5000,
    autoplayHoverPause: true,
    responsiveClass: true,
    responsive: {
        0: {
            items: 1,
        },
        600: {
            items: 2,
        },
        991: {
            items: 4,
        }
    }
})
$("#event-gallery-slider").owlCarousel({
    margin: 20,
    loop: true,
    nav: false,
    dots: false,
    autoplay: true,
    autoplayTimeout: 5000,
    autoplayHoverPause: true,
    responsiveClass: true,
    responsive: {
        0: {
            items: 1,
        },
        600: {
            items: 3,
        },
        991: {
            items: 5,
        }
    }
})
// $('.instagram-listing').owlCarousel({
//     loop: true,
//     items: 5,
//     autoplay: true,
//     slideTransition: 'linear',
//     autoplayHoverPause: true,
//     autoplaySpeed: 6000,
//     smartSpeed: 6000,
//     // center: true,
// });
$(document).ready(function () {
    $("#photobar-slider").owlCarousel({
        margin: 10,
        loop: true,
        nav: false,
        dots: false,
        autoplay: true,
        slideTransition: 'linear',
        autoplayHoverPause: true,
        autoplaySpeed: 6000,
        smartSpeed: 6000,
        responsiveClass: true,
        responsive: {
            0: {
                items: 4,
            },
            600: {
                items: 5,
            },
            991: {
                items: 6,
            }
        }
    })

    $('#photobar-slider').trigger('play.owl.autoplay', [2000]);
    function setSpeed() {
        $('#photobar-slider').trigger('play.owl.autoplay', [6000]);
    }
    setTimeout(setSpeed, 1000);
});


$('.testimonials-slider').owlCarousel({
    center: true,
    loop: true,
    margin: 5,
    autoplay: true,
    autoplayTimeout: 8000,
    dots: false,
    nav: false,
    responsive: {
        0: {
            items: 1,
        },
        767: {
            items: 2,
        },
        // 992: {
        //     items: 3
        // }
    }
});

window.onload = function () {
    $(".loader").fadeOut();
}

$(".hyperlink").click(function () {
    window.open($(this).data("link"), "_blank", `toolbar=yes,scrollbars=yes,resizable=yes,top=100,left=${screen.width / 6},width=${screen.width / 1.5},height=${screen.height / 1.5}`);
})


// teams-slider
$(".team-sec .teams-slider .team-item").click(function () {
    if (!$(this).hasClass("active-slide")) {
        $(".team-sec .teams-slider .team-item").removeClass('active-slide')
        $(this).addClass("active-slide")
    }
})
document.addEventListener("DOMContentLoaded", function () {
    if (!window.gsap || !window.ScrollTrigger) {
        return;
    }

    gsap.registerPlugin(ScrollTrigger);

    gsap.to(".loan-marquee-track", {
        xPercent: -50,
        ease: "none",
        scrollTrigger: {
            trigger: ".loan-marquee-sec",
            start: "top bottom",
            end: "bottom top",
            scrub: 1
        }
    });
});


document.addEventListener("DOMContentLoaded", function () {
    if (!window.gsap || !window.ScrollTrigger) {
        return;
    }

    gsap.registerPlugin(ScrollTrigger);

    // IMAGE ANIMATION
    gsap.from(".about-img-one", {
        x: -80,
        opacity: 0,
        duration: 1,
        ease: "power3.out",
        scrollTrigger: {
            trigger: ".about-sec",
            start: "top 75%"
        }
    });

    gsap.from(".about-img-two", {
        y: 80,
        opacity: 0,
        duration: 1,
        delay: 0.2,
        ease: "power3.out",
        scrollTrigger: {
            trigger: ".about-sec",
            start: "top 75%"
        }
    });

    // CONTENT ANIMATION
    gsap.from(".about-content > *", {
        y: 40,
        opacity: 0,
        stagger: 0.12,
        duration: 0.8,
        ease: "power3.out",
        scrollTrigger: {
            trigger: ".about-content",
            start: "top 75%"
        }
    });

    // COUNTER
    const counters = document.querySelectorAll(".counter");

    counters.forEach(counter => {

        gsap.fromTo(counter,
            {
                innerText: 0
            },
            {
                innerText: counter.dataset.count,
                duration: 2,
                ease: "power1.out",
                snap: { innerText: 1 },

                scrollTrigger: {
                    trigger: counter,
                    start: "top 85%"
                },

                onUpdate: function () {
                    counter.innerText = Math.floor(counter.innerText);
                }
            }
        );

    });

});

$(document).ready(function () {
    $(".areas-slider").owlCarousel({
        loop: true,
        margin: 12,
        nav: true,
        dots: false,
        autoplay: true,
        autoplayTimeout: 3000,
        smartSpeed: 700,
        navText: [
            '<span class="slider-chevron slider-chevron-left" aria-hidden="true"></span>',
            '<span class="slider-chevron slider-chevron-right" aria-hidden="true"></span>'
        ],
        responsive: {
            0: {
                items: 1
            },
            576: {
                items: 2
            },
            768: {
                items: 3
            },
            992: {
                items: 3
            },
            1200: {
                items: 4
            }
        }
    });
});
document.addEventListener("DOMContentLoaded", function () {
    if (!window.gsap || !window.ScrollTrigger) {
        return;
    }

    gsap.registerPlugin(ScrollTrigger);

    gsap.from(".how-mini-title", {
        y: 30,
        opacity: 0,
        duration: 0.7,
        ease: "power3.out",
        scrollTrigger: {
            trigger: ".how-works-sec",
            start: "top 75%"
        }
    });

    gsap.from(".how-works-head h2", {
        y: 40,
        opacity: 0,
        duration: 0.8,
        delay: 0.1,
        ease: "power3.out",
        scrollTrigger: {
            trigger: ".how-works-sec",
            start: "top 75%"
        }
    });

    gsap.from(".how-card", {
        y: 70,
        opacity: 0,
        duration: 0.9,
        stagger: 0.15,
        ease: "power3.out",
        scrollTrigger: {
            trigger: ".how-works-row",
            start: "top 80%"
        }
    });
});
$(document).ready(function () {
    const teamSlider = $(".team-slider");

    teamSlider.owlCarousel({
        center: true,
        loop: true,
        margin: 10,
        slideBy: 1,
        nav: true,
        dots: false,
        autoplay: true,
        autoplayTimeout: 3500,
        autoplayHoverPause: true,
        smartSpeed: 700,
        navText: [
            '<span class="slider-chevron slider-chevron-left" aria-hidden="true"></span>',
            '<span class="slider-chevron slider-chevron-right" aria-hidden="true"></span>'
        ],
        responsive: {
            0: { items: 1 },
            768: { items: 1 },
            992: { items: 3 }
        }
    });
});
document.addEventListener("DOMContentLoaded", function () {
    const successSection = document.querySelector(".success-sec");

    if (!successSection || !window.gsap) {
        return;
    }

    let successAnimated = false;

    function animateSuccessSection() {
        if (successAnimated) {
            return;
        }

        successAnimated = true;

        gsap.timeline({ defaults: { ease: "power3.out" } })
            .from(".success-mini-title", {
                y: 30,
                opacity: 0,
                duration: 0.65,
                clearProps: "opacity,transform"
            })
            .from(".success-head h2", {
                y: 40,
                opacity: 0,
                duration: 0.75,
                clearProps: "opacity,transform"
            }, "-=0.35")
            .from(".success-card", {
                y: 70,
                opacity: 0,
                scale: 0.96,
                duration: 0.85,
                stagger: 0.12,
                clearProps: "opacity,transform"
            }, "-=0.25");
    }

    if ("IntersectionObserver" in window) {
        const successObserver = new IntersectionObserver(function (entries, observer) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    animateSuccessSection();
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.25
        });

        successObserver.observe(successSection);
    } else {
        animateSuccessSection();
    }
});
$(document).ready(function () {
    const testimonialSlider = $(".testimonial-slider");

    testimonialSlider.owlCarousel({
        loop: true,
        margin: 20,
        nav: true,
        dots: false,
        items: 1,
        smartSpeed: 700,
        autoplay: true,
        autoplayTimeout: 4000,
        navText: [
            '<i class="fa-solid fa-arrow-left"></i>',
            '<i class="fa-solid fa-arrow-right"></i>'
        ]
    });

    const testimonialSection = document.querySelector(".testimonial-sec");

    if (!testimonialSection || !window.gsap) {
        return;
    }

    const testimonialTargets = {
        bg: testimonialSection.querySelector(".testimonial-bg img"),
        slider: testimonialSection.querySelector(".testimonial-slider"),
        cards: testimonialSection.querySelectorAll(".testimonial-card"),
        stars: testimonialSection.querySelectorAll(".stars i"),
        quotes: testimonialSection.querySelectorAll(".testimonial-card h3"),
        users: testimonialSection.querySelectorAll(".testimonial-user"),
        nav: testimonialSection.querySelectorAll(".owl-nav button")
    };

    gsap.set(testimonialTargets.bg, { scale: 1.12, opacity: 0.68 });
    gsap.set(testimonialTargets.slider, { y: 80, opacity: 0 });
    gsap.set(testimonialTargets.cards, { y: 54, scale: 0.92, rotationX: 10, transformOrigin: "50% 100%" });
    gsap.set(testimonialTargets.stars, { y: 14, opacity: 0, scale: 0 });
    gsap.set(testimonialTargets.quotes, { y: 24, opacity: 0 });
    gsap.set(testimonialTargets.users, { y: 20, opacity: 0 });
    gsap.set(testimonialTargets.nav, { opacity: 0, scale: 0.7 });

    let testimonialAnimated = false;

    function animateTestimonials() {
        if (testimonialAnimated) {
            return;
        }

        testimonialAnimated = true;

        gsap.timeline({ defaults: { ease: "power3.out" } })
            .to(testimonialTargets.bg, {
                scale: 1,
                opacity: 1,
                duration: 0.55
            })
            .to(testimonialTargets.slider, {
                y: 0,
                opacity: 1,
                duration: 0.36
            }, "-=0.38")
            .to(testimonialTargets.cards, {
                y: 0,
                scale: 1,
                rotationX: 0,
                duration: 0.42,
                stagger: 0.04,
                clearProps: "transform"
            }, "-=0.28")
            .to(testimonialTargets.stars, {
                y: 0,
                opacity: 1,
                scale: 1,
                duration: 0.24,
                stagger: 0.025
            }, "-=0.26")
            .to(testimonialTargets.quotes, {
                y: 0,
                opacity: 1,
                duration: 0.32,
                stagger: 0.035
            }, "-=0.16")
            .to(testimonialTargets.users, {
                y: 0,
                opacity: 1,
                duration: 0.28,
                stagger: 0.035
            }, "-=0.18")
            .to(testimonialTargets.nav, {
                opacity: 1,
                scale: 1,
                duration: 0.22,
                stagger: 0.04,
                clearProps: "transform"
            }, "-=0.16");
    }

    if ("IntersectionObserver" in window) {
        const testimonialObserver = new IntersectionObserver(function (entries, observer) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    animateTestimonials();
                    observer.unobserve(entry.target);
                }
            });
        }, {
            rootMargin: "0px 0px -18% 0px",
            threshold: 0.12
        });

        testimonialObserver.observe(testimonialSection);
    } else {
        animateTestimonials();
    }
});

document.addEventListener("DOMContentLoaded", function () {
    if (!window.gsap) {
        return;
    }

    const animatedSections = document.querySelectorAll("main > section:not(.success-sec):not(.testimonial-sec):not(.contact-sec)");

    function getSectionTargets(section) {
        return {
            eyebrow: section.querySelectorAll(".small-title, .team-mini-title, .how-mini-title, .areas-mini-title, .approach-mini-title, .banner-first-p"),
            headings: section.querySelectorAll("h1, h2"),
            copy: section.querySelectorAll(".banner-p, .mortgage-content > p, .team-head > p, .approach-head p, .areas-head p, .how-works-head p, .about-content p"),
            actions: section.querySelectorAll(".banner-actions, .know-more, .about-btn, .solution-card a"),
            cards: section.querySelectorAll(".banner-feature-card, .solution-card, .loan-item, .loan-detail-panel, .about-counter-wrap, .approach-card, .area-card, .how-card, .team-card"),
            visuals: section.querySelectorAll(".main-banner-img, .mortgage-img, .about-img-one, .about-img-two, .team-card img")
        };
    }

    function prepSection(section) {
        const targets = getSectionTargets(section);

        gsap.set(section, { opacity: 1 });
        gsap.set(targets.eyebrow, { y: 24, opacity: 0 });
        gsap.set(targets.headings, { y: 46, opacity: 0 });
        gsap.set(targets.copy, { y: 28, opacity: 0 });
        gsap.set(targets.actions, { y: 24, opacity: 0 });
        gsap.set(targets.cards, { y: 58, opacity: 0, scale: 0.96 });
        gsap.set(targets.visuals, { y: 42, opacity: 0, scale: 1.04 });
    }

    function animateSection(section) {
        const targets = getSectionTargets(section);

        gsap.timeline({ defaults: { ease: "power3.out" } })
            .to(targets.eyebrow, {
                y: 0,
                opacity: 1,
                duration: 0.28,
                stagger: 0.035,
                clearProps: "opacity,transform"
            })
            .to(targets.headings, {
                y: 0,
                opacity: 1,
                duration: 0.42,
                stagger: 0.035,
                clearProps: "opacity,transform"
            }, "-=0.18")
            .to(targets.copy, {
                y: 0,
                opacity: 1,
                duration: 0.34,
                stagger: 0.035,
                clearProps: "opacity,transform"
            }, "-=0.22")
            .to(targets.visuals, {
                y: 0,
                opacity: 1,
                scale: 1,
                duration: 0.46,
                stagger: 0.04,
                clearProps: "opacity,transform"
            }, "-=0.26")
            .to(targets.cards, {
                y: 0,
                opacity: 1,
                scale: 1,
                duration: 0.4,
                stagger: 0.045,
                clearProps: "opacity,transform"
            }, "-=0.3")
            .to(targets.actions, {
                y: 0,
                opacity: 1,
                duration: 0.28,
                stagger: 0.035,
                clearProps: "opacity,transform"
            }, "-=0.22");
    }

    animatedSections.forEach(function (section) {
        prepSection(section);
    });

    if ("IntersectionObserver" in window) {
        const sectionObserver = new IntersectionObserver(function (entries, observer) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    animateSection(entry.target);
                    observer.unobserve(entry.target);
                }
            });
        }, {
            rootMargin: "0px 0px -18% 0px",
            threshold: 0.12
        });

        animatedSections.forEach(function (section) {
            sectionObserver.observe(section);
        });
    } else {
        animatedSections.forEach(function (section) {
            animateSection(section);
        });
    }
});
document.addEventListener("DOMContentLoaded", function () {
    const contactSection = document.querySelector(".contact-sec");

    if (!contactSection || !window.gsap) {
        return;
    }

    const contactTargets = {
        info: contactSection.querySelectorAll(".contact-mini-title, .contact-info h2, .contact-text"),
        items: contactSection.querySelectorAll(".contact-item"),
        icons: contactSection.querySelectorAll(".contact-item i"),
        formWrap: contactSection.querySelector(".contact-form-wrap"),
        formFields: contactSection.querySelectorAll(".contact-form .col-md-6, .contact-form .col-md-12")
    };

    gsap.set(contactTargets.info, { x: -42, opacity: 0 });
    gsap.set(contactTargets.items, { x: -34, opacity: 0, scale: 0.96 });
    gsap.set(contactTargets.icons, { scale: 0, rotation: -18 });
    gsap.set(contactTargets.formWrap, { x: 54, opacity: 0, scale: 0.96 });
    gsap.set(contactTargets.formFields, { y: 24, opacity: 0 });

    let contactAnimated = false;

    function animateContactSection() {
        if (contactAnimated) {
            return;
        }

        contactAnimated = true;

        gsap.timeline({ defaults: { ease: "power3.out" } })
            .to(contactTargets.info, {
                x: 0,
                opacity: 1,
                duration: 0.36,
                stagger: 0.045,
                clearProps: "opacity,transform"
            })
            .to(contactTargets.items, {
                x: 0,
                opacity: 1,
                scale: 1,
                duration: 0.38,
                stagger: 0.055,
                clearProps: "opacity,transform"
            }, "-=0.18")
            .to(contactTargets.icons, {
                scale: 1,
                rotation: 0,
                duration: 0.28,
                stagger: 0.045,
                clearProps: "transform"
            }, "-=0.28")
            .to(contactTargets.formWrap, {
                x: 0,
                opacity: 1,
                scale: 1,
                duration: 0.42,
                clearProps: "opacity,transform"
            }, "-=0.35")
            .to(contactTargets.formFields, {
                y: 0,
                opacity: 1,
                duration: 0.28,
                stagger: 0.035,
                clearProps: "opacity,transform"
            }, "-=0.22");
    }

    if ("IntersectionObserver" in window) {
        const contactObserver = new IntersectionObserver(function (entries, observer) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    animateContactSection();
                    observer.unobserve(entry.target);
                }
            });
        }, {
            rootMargin: "0px 0px -18% 0px",
            threshold: 0.12
        });

        contactObserver.observe(contactSection);
    } else {
        animateContactSection();
    }
});
document.addEventListener("DOMContentLoaded", function () {
    gsap.registerPlugin(ScrollTrigger);

    gsap.from(".loan-cta-box", {
        y: 70,
        opacity: 0,
        scale: 0.94,
        duration: 0.9,
        ease: "power3.out",
        scrollTrigger: {
            trigger: ".loan-cta-sec",
            start: "top 80%"
        }
    });

    gsap.from(".loan-cta-content h2, .loan-cta-content p, .loan-cta-btn", {
        y: 35,
        opacity: 0,
        duration: 0.65,
        stagger: 0.12,
        ease: "power3.out",
        scrollTrigger: {
            trigger: ".loan-cta-box",
            start: "top 82%"
        }
    });
});

document.addEventListener("DOMContentLoaded", function () {
    const forms = document.querySelectorAll(".inquiry-form");

    if (!forms.length) {
        return;
    }

    function makePattern(unicodePattern, fallbackPattern) {
        try {
            return new RegExp(unicodePattern, "u");
        } catch (error) {
            return fallbackPattern;
        }
    }

    const namePattern = makePattern("^[\\p{L}][\\p{L}\\p{M} .'-]{1,49}$", /^[A-Za-z][A-Za-z .'-]{1,49}$/);
    const emailPattern = /^[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,}$/i;
    const phonePattern = /^\+?[0-9][0-9\s().-]{8,20}$/;
    const messagePattern = makePattern("^[\\p{L}\\p{N}\\p{P}\\p{S}\\s]+$", /^[A-Za-z0-9\s.,!?'"()&:;\/+\-$#%@]+$/);
    const messageContentPattern = makePattern("[\\p{L}\\p{N}]", /[A-Za-z0-9]/);

    function getField(form, name) {
        return form.querySelector(`[name="${name}"]`);
    }

    function fieldWrap(field) {
        return field.closest(".col-md-6, .col-md-12") || field.parentElement;
    }

    function clearFieldError(field) {
        if (!field) {
            return;
        }

        const wrap = fieldWrap(field);
        const error = wrap.querySelector(".field-error");

        field.classList.remove("is-invalid");
        field.removeAttribute("aria-invalid");
        field.removeAttribute("aria-describedby");
        wrap.classList.remove("has-error");

        if (error) {
            error.remove();
        }
    }

    function setFieldError(field, message) {
        if (!field) {
            return;
        }

        const wrap = fieldWrap(field);
        let error = wrap.querySelector(".field-error");

        if (!error) {
            error = document.createElement("span");
            error.className = "field-error";
            wrap.appendChild(error);
        }

        error.id = `${field.id || field.name}_error`;
        error.textContent = message;
        field.classList.add("is-invalid");
        field.setAttribute("aria-invalid", "true");
        field.setAttribute("aria-describedby", error.id);
        wrap.classList.add("has-error");
    }

    function showFormAlert(form, type, message) {
        const alert = form.querySelector(".form-alert");

        if (!alert) {
            return;
        }

        alert.className = `form-alert ${type} is-visible`;
        alert.textContent = message;
    }

    function clearFormAlert(form) {
        const alert = form.querySelector(".form-alert");

        if (!alert) {
            return;
        }

        alert.className = "form-alert";
        alert.textContent = "";
    }

    function validateForm(form) {
        const errors = {};
        const fields = {
            first_name: getField(form, "first_name"),
            last_name: getField(form, "last_name"),
            email: getField(form, "email"),
            phone: getField(form, "phone"),
            loan_goal: getField(form, "loan_goal"),
            message: getField(form, "message")
        };

        Object.keys(fields).forEach(function (key) {
            clearFieldError(fields[key]);
        });

        const firstName = fields.first_name.value.trim();
        const lastName = fields.last_name.value.trim();
        const email = fields.email.value.trim();
        const phone = fields.phone.value.trim();
        const loanGoal = fields.loan_goal.value.trim();
        const message = fields.message.value.trim();
        const phoneDigits = phone.replace(/\D/g, "");
        const loanOptionExists = Array.from(fields.loan_goal.options).some(function (option) {
            return option.value === loanGoal && option.value !== "";
        });

        if (!namePattern.test(firstName)) {
            errors.first_name = "Enter a valid first name using 2-50 letters.";
        }

        if (!namePattern.test(lastName)) {
            errors.last_name = "Enter a valid last name using 2-50 letters.";
        }

        if (!emailPattern.test(email)) {
            errors.email = "Enter a valid email address.";
        }

        if (!phonePattern.test(phone) || phoneDigits.length < 10 || phoneDigits.length > 15) {
            errors.phone = "Enter a valid phone number with 10-15 digits.";
        }

        if (!loanGoal || !loanOptionExists) {
            errors.loan_goal = "Select a loan goal.";
        }

        if (message.length < 10 || message.length > 1000 || !messagePattern.test(message) || !messageContentPattern.test(message)) {
            errors.message = "Enter a message between 10 and 1000 characters.";
        }

        Object.keys(errors).forEach(function (name) {
            setFieldError(fields[name], errors[name]);
        });

        return errors;
    }

    function focusFirstInvalid(form) {
        const firstInvalid = form.querySelector(".is-invalid");

        if (!firstInvalid) {
            return;
        }

        try {
            firstInvalid.focus({ preventScroll: false });
        } catch (error) {
            firstInvalid.focus();
        }
    }

    forms.forEach(function (form) {
        const button = form.querySelector('button[type="submit"]');
        const defaultButtonText = button ? button.textContent : "";

        form.querySelectorAll("input[name], select[name], textarea[name]").forEach(function (field) {
            if (field.classList.contains("inquiry-hp")) {
                return;
            }

            const eventName = field.tagName.toLowerCase() === "select" ? "change" : "input";
            field.addEventListener(eventName, function () {
                clearFieldError(field);
            });
        });

        form.addEventListener("submit", function (event) {
            event.preventDefault();
            clearFormAlert(form);

            const errors = validateForm(form);

            if (Object.keys(errors).length) {
                showFormAlert(form, "error", "Please review the highlighted fields and try again.");
                focusFirstInvalid(form);
                return;
            }

            if (button) {
                button.disabled = true;
                button.textContent = "Sending...";
            }

            form.querySelectorAll(".inquiry-hp").forEach(function (field) {
                field.value = "";
            });

            fetch(form.action, {
                method: "POST",
                body: new FormData(form),
                headers: {
                    "Accept": "application/json",
                    "X-Requested-With": "XMLHttpRequest"
                }
            })
                .then(function (response) {
                    return response.json().catch(function () {
                        return {};
                    }).then(function (data) {
                        return {
                            ok: response.ok,
                            data: data
                        };
                    });
                })
                .then(function (result) {
                    const data = result.data || {};

                    if (!result.ok || !data.success) {
                        if (data.errors) {
                            Object.keys(data.errors).forEach(function (name) {
                                setFieldError(getField(form, name), data.errors[name]);
                            });
                        }

                        showFormAlert(form, "error", data.message || "We could not send your message right now. Please try again.");
                        focusFirstInvalid(form);
                        return;
                    }

                    form.reset();
                    showFormAlert(form, "success", data.message || "Thank you. Your inquiry has been sent successfully.");
                })
                .catch(function () {
                    showFormAlert(form, "error", "We could not submit your inquiry. Please check your connection or call us at (919) 720-5875.");
                })
                .finally(function () {
                    if (button) {
                        button.disabled = false;
                        button.textContent = defaultButtonText;
                    }
                });
        });
    });
});
