jQuery(function($) {
$(".ham").click(function () {
    $(".ham").toggleClass("closeMenu");
    $(".menu").toggleClass("show-menu");
});
$(".megamenu-open").click(function () {
    $(".megamenu-open").toggleClass("closeMenu");
    $(".mega-menu").toggleClass("show-drop-down");
});



var btn = $('#back-to-top-button');

$(window).scroll(function() {
    if ($(window).scrollTop() > 300) {
        btn.addClass('show');
    } else {
        btn.removeClass('show');
    }
});

btn.on('click', function(e) {
    e.preventDefault();
        $('html, body').animate({scrollTop:0}, '300');
});



// banner three slider ***
var sliderActive2 = ".banner-slider3";
var sliderInit2 = new Swiper(sliderActive2, {
    loop: true,
    slidesPerView: 1,
    effect: "fade",
    speed: 3000,
    autoplay: {
        delay: 7000,
        disableOnInteraction: false,
    },
    navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev",
    },
    pagination: {
        el: ".banner-dot",
        clickable: true,
    },
});
// Here this is use for animate ***
function animated_swiper(selector, init) {
    var animated = function animated() {
        $(selector + " [data-animation]").each(function () {
            var anim = $(this).data("animation");
            var delay = $(this).data("delay");
            var duration = $(this).data("duration");
            $(this)
                .removeClass("anim" + anim)
                .addClass(anim + " animated")
                .css({
                    webkitAnimationDelay: delay,
                    animationDelay: delay,
                    webkitAnimationDuration: duration,
                    animationDuration: duration,
                })
                .one("animationend", function () {
                    $(this).removeClass(anim + " animated");
                });
        });
    };
animated();
init.on("slideChange", function () {
    $(sliderActive1 + " [data-animation]").removeClass("animated");
});
init.on("slideChange", animated);
}
animated_swiper(sliderActive2, sliderInit2);


window.onscroll = function() {myFunction()};

var navbar = document.getElementById("navbar");
var sticky = navbar.offsetTop;

function myFunction() {
    if (window.pageYOffset >= sticky) {
    navbar.classList.add("sticky")
    } else {
    navbar.classList.remove("sticky");
    }
};



const cursor = document.querySelector('.cursor');

document.addEventListener('mousemove', e => {
    cursor.setAttribute("style", "top: " + (e.pageY - 10) + "px; left: " + (e.pageX - 10) + "px;")
});

document.addEventListener('click', e => {
    cursor.classList.add("expand");
    setTimeout(() => {
        cursor.classList.remove("expand");
    }, 500);
});


});
// Plain JS wrapped inside DOMContentLoaded
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchInput');
    const suggestionsBox = document.getElementById('suggestions');
    const searchButton = document.querySelector('.search-icon');

    if (!searchInput || !suggestionsBox || !searchButton) {
        console.warn('Search elements not found in DOM.');
        return; // Stop if elements are missing
    }

    searchInput.addEventListener('input', () => {
        const input = searchInput.value.trim();

        if (input.length < 3) {
            suggestionsBox.style.display = 'none';
            suggestionsBox.innerHTML = '';
            return;
        }

        fetch(my_ajax_object.ajax_url + '?action=search_posts&term=' + encodeURIComponent(input))
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not OK');
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    const results = data.data;
                    suggestionsBox.innerHTML = '';
                    if (results.length > 0) {
                        results.forEach(item => {
                            const div = document.createElement('div');
                            div.textContent = item.title;
                            div.classList.add('suggestion-item');
                            div.style.padding = '8px';
                            div.style.cursor = 'pointer';

                            // Click to open post
                            div.addEventListener('click', () => {
                                window.location.href = item.url;
                            });

                            suggestionsBox.appendChild(div);
                        });
                        suggestionsBox.style.display = 'block';
                    } else {
                        suggestionsBox.style.display = 'none';
                    }
                } else {
                    console.error('Server error:', data.data);
                    suggestionsBox.style.display = 'none';
                }
            })
            .catch(error => {
                console.error('Fetch error:', error);
                suggestionsBox.style.display = 'none';
            });
    });

    // Enter key press redirects to search page
    searchInput.addEventListener('keydown', (event) => {
        if (event.key === 'Enter') {
            event.preventDefault();
            const query = searchInput.value.trim();
            if (query.length > 0) {
                window.location.href = `${my_ajax_object.home_url}?s=${encodeURIComponent(query)}`;
            }
        }
    });

    // Search button click redirects to search page
    searchButton.addEventListener('click', () => {
        const query = searchInput.value.trim();
        if (query.length > 0) {
            window.location.href = `${my_ajax_object.home_url}?s=${encodeURIComponent(query)}`;
        }
    });

    // Click outside search box hides suggestions
    document.addEventListener('click', (e) => {
        if (!e.target.closest('.search-box')) {
            suggestionsBox.style.display = 'none';
        }
    });
});