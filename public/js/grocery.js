$(function () {
    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
    });

    $(".btn-add-cart").on("click", function (e) {
        e.preventDefault();
        const url = $(this).data("url");
        const qty = $(this).data("qty") || 1;
        $.post(url, { quantity: qty }, function (res) {
            if (res.success) {
                $("#cart-count, #cart-count-desktop").text(res.cart_count);
                Swal.fire({
                    icon: "success",
                    title: res.message,
                    timer: 1500,
                    showConfirmButton: false,
                });
            }
        }).fail(function (xhr) {
            Swal.fire({
                icon: "error",
                title: xhr.responseJSON?.message || "Could not add to cart",
            });
        });
    });

    $(document).on("submit", ".wishlist-toggle-form", function (e) {
        e.preventDefault();
        const form = $(this);
        const button = form.find("button");

        button.prop("disabled", true);
        $.post(form.attr("action"), form.serialize(), function (res) {
            if (!res.success) return;

            const icon = button.find("i");
            icon.toggleClass("bi-heart", !res.added).toggleClass(
                "bi-heart-fill",
                res.added,
            );
            button.toggleClass("active", res.added);
            form.closest(".product-card")
                .find(".product-heart-count")
                .html('<i class="bi bi-heart me-1"></i>' + res.likes_count);
            $(".product-detail-like-count").html(
                '<i class="bi bi-heart me-1"></i>' + res.likes_count + " likes",
            );
            Swal.fire({
                icon: "success",
                title: res.message,
                timer: 1200,
                showConfirmButton: false,
            });
        })
            .fail(function (xhr) {
                Swal.fire({
                    icon: "error",
                    title:
                        xhr.responseJSON?.message ||
                        "Please login to like this product",
                });
            })
            .always(function () {
                button.prop("disabled", false);
            });
    });

    $("#product-search").on("keyup", function () {
        const q = $(this).val();
        if (q.length < 2) return;
        $.get("/products/search", { q: q }, function (res) {
            $("#search-results").html(res.html);
        });
    });

    const heroCarouselEl = document.getElementById("heroCarousel");
    if (heroCarouselEl) {
        if (typeof bootstrap !== "undefined" && bootstrap.Carousel) {
            new bootstrap.Carousel(heroCarouselEl, {
                interval: 3000,
                ride: "carousel",
                pause: "hover",
                wrap: true,
                touch: true,
            });
        } else if (
            typeof jQuery !== "undefined" &&
            $(heroCarouselEl).carousel
        ) {
            $(heroCarouselEl).carousel({
                interval: 3000,
                pause: "hover",
                wrap: true,
                touch: true,
            });
        } else {
            console.warn(
                "Hero carousel could not initialize: Bootstrap carousel not available.",
            );
        }
    }
});
