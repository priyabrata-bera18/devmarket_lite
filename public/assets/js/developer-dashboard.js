/**
 * DevMarket Lite - Developer Dashboard Interactive Script
 * File: public/assets/js/developer-dashboard.js
 */

// Global modal open/close functions exposed immediately
window.openSuggestCategoryModal = function (e) {
    if (e) {
        e.preventDefault();
        e.stopPropagation();
    }
    const modal = document.getElementById("suggestCategoryModal");
    if (!modal) return;

    // Ensure modal sits directly under document.body so nothing clips it
    if (modal.parentElement !== document.body) {
        document.body.appendChild(modal);
    }

    modal.classList.add("show");
    modal.style.setProperty("display", "flex", "important");
    modal.setAttribute("aria-hidden", "false");
    document.body.style.overflow = "hidden";

    const input = document.getElementById("suggestCatName");
    if (input) {
        setTimeout(() => input.focus(), 60);
    }
};

window.closeSuggestCategoryModal = function (e) {
    if (e) {
        e.preventDefault();
        e.stopPropagation();
    }
    const modal = document.getElementById("suggestCategoryModal");
    if (!modal) return;

    modal.classList.remove("show");
    modal.style.setProperty("display", "none", "important");
    modal.setAttribute("aria-hidden", "true");
    document.body.style.overflow = "";
};

(function () {
    "use strict";

    function setupDashboard() {
        initGSAPAnimations();
        initModalEvents();
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", setupDashboard);
    } else {
        setupDashboard();
    }

    /**
     * Safe GSAP Animation Handler (Will not crash if GSAP is absent)
     */
    function initGSAPAnimations() {
        try {
            if (typeof window.gsap === "undefined") return;

            const prefersReduced = window.matchMedia(
                "(prefers-reduced-motion: reduce)",
            ).matches;
            if (prefersReduced) return;

            const tl = window.gsap.timeline({
                defaults: { ease: "power3.out" },
            });

            if (document.querySelector(".dm-dev-breadcrumb-wrap")) {
                tl.from(".dm-dev-breadcrumb-wrap", {
                    opacity: 0,
                    y: -10,
                    duration: 0.4,
                });
            }

            if (document.querySelector(".dm-dev-hero-card")) {
                tl.from(
                    ".dm-dev-hero-card",
                    {
                        opacity: 0,
                        y: 20,
                        duration: 0.55,
                    },
                    "-=0.2",
                );
            }

            if (document.querySelectorAll(".dm-stat-card").length) {
                tl.from(
                    ".dm-stat-card",
                    {
                        opacity: 0,
                        y: 20,
                        duration: 0.45,
                        stagger: 0.08,
                    },
                    "-=0.3",
                );
            }

            if (document.querySelector(".dm-dev-workspace-grid")) {
                tl.from(
                    ".dm-dev-workspace-grid > *",
                    {
                        opacity: 0,
                        y: 25,
                        duration: 0.5,
                        stagger: 0.12,
                    },
                    "-=0.25",
                );
            }
        } catch (err) {
            console.warn("GSAP animation skipped:", err);
        }
    }

    /**
     * Modal event bindings
     */
    function initModalEvents() {
        const modal = document.getElementById("suggestCategoryModal");
        if (!modal) return;

        // Ensure modal is under body from start
        if (modal.parentElement !== document.body) {
            document.body.appendChild(modal);
        }

        const closeBtn = document.getElementById("btnCloseCategoryModal");
        const cancelBtn = document.getElementById("btnCancelCategoryModal");
        const form = document.getElementById("suggestCategoryForm");

        if (closeBtn) closeBtn.onclick = window.closeSuggestCategoryModal;
        if (cancelBtn) cancelBtn.onclick = window.closeSuggestCategoryModal;

        // Close on clicking backdrop outside card
        modal.addEventListener("click", function (e) {
            if (e.target === modal) {
                window.closeSuggestCategoryModal(e);
            }
        });

        // Close on ESC
        document.addEventListener("keydown", function (e) {
            if (e.key === "Escape" && modal.classList.contains("show")) {
                window.closeSuggestCategoryModal(e);
            }
        });

        // Reopen if validation errors exist on load
        if (modal.querySelector(".dm-error-feedback, .is-invalid")) {
            window.openSuggestCategoryModal();
        }

        // Modal Image Dropzone & Preview Handler
        const modalImgInput = document.getElementById("suggestCatImage");
        const modalImgDropzone = document.getElementById("modalCatImageDropzone");
        const modalPreviewImg = document.getElementById("modalCatPreviewImg");
        const modalPlaceholderIcon = document.getElementById("modalCatPlaceholderIcon");
        const modalFileName = document.getElementById("modalCatFileName");
        const modalRemoveBtn = document.getElementById("modalCatRemoveImgBtn");

        function handleModalImage(file) {
            if (!file) return;

            if (!file.type.match(/^image\/(png|jpe?g|webp|svg\+xml)$/i)) {
                alert("Please select a valid image file (PNG, JPG, WebP, or SVG).");
                if (modalImgInput) modalImgInput.value = "";
                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                alert("File size exceeds 2MB limit. Please choose a smaller image.");
                if (modalImgInput) modalImgInput.value = "";
                return;
            }

            const reader = new FileReader();
            reader.onload = function (e) {
                if (modalPreviewImg) {
                    modalPreviewImg.src = e.target.result;
                    modalPreviewImg.style.display = "block";
                }
                if (modalPlaceholderIcon) {
                    modalPlaceholderIcon.style.display = "none";
                }
                if (modalFileName) {
                    modalFileName.textContent = `${file.name} (${(file.size / 1024).toFixed(1)} KB)`;
                    modalFileName.classList.add("text-primary", "fw-semibold");
                }
                if (modalRemoveBtn) {
                    modalRemoveBtn.style.display = "inline-flex";
                }
            };
            reader.readAsDataURL(file);
        }

        if (modalImgInput) {
            modalImgInput.addEventListener("change", function () {
                if (this.files && this.files[0]) {
                    handleModalImage(this.files[0]);
                }
            });
        }

        if (modalRemoveBtn && modalImgInput) {
            modalRemoveBtn.addEventListener("click", function () {
                modalImgInput.value = "";
                if (modalPreviewImg) {
                    modalPreviewImg.src = "";
                    modalPreviewImg.style.display = "none";
                }
                if (modalPlaceholderIcon) {
                    modalPlaceholderIcon.style.display = "block";
                }
                if (modalFileName) {
                    modalFileName.textContent = "PNG, JPG, WebP, SVG (Square icon)";
                    modalFileName.classList.remove("text-primary", "fw-semibold");
                }
                modalRemoveBtn.style.display = "none";
            });
        }

        if (modalImgDropzone) {
            ["dragenter", "dragover"].forEach((evt) => {
                modalImgDropzone.addEventListener(evt, (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    modalImgDropzone.classList.add("dragover");
                });
            });

            ["dragleave", "drop"].forEach((evt) => {
                modalImgDropzone.addEventListener(evt, (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    modalImgDropzone.classList.remove("dragover");
                });
            });

            modalImgDropzone.addEventListener("drop", (e) => {
                const dt = e.dataTransfer;
                if (dt && dt.files && dt.files[0]) {
                    if (modalImgInput) {
                        modalImgInput.files = dt.files;
                    }
                    handleModalImage(dt.files[0]);
                }
            });
        }

        // Handle button submit spinner
        if (form) {
            form.addEventListener("submit", function (e) {
                const catName = document
                    .getElementById("suggestCatName")
                    ?.value.trim();
                if (!catName) {
                    e.preventDefault();
                    return;
                }
                const submitBtn = form.querySelector('button[type="submit"]');
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML =
                        '<span class="spinner-border spinner-border-sm me-2"></span>Submitting...';
                }
            });
        }
    }
})();
