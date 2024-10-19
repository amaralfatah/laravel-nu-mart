(function() {
    // Autosize for textarea
    var e = document.querySelector("#autosize-demo");
    if (e) {
        autosize(e);
    }

    // Cleave.js input masks
    var t = document.querySelector(".credit-card-mask"),
        r = document.querySelector(".phone-number-mask"),
        a = document.querySelector(".date-mask"),
        n = document.querySelector(".time-mask"),
        o = document.querySelector(".numeral-mask"),
        l = document.querySelector(".block-mask"),
        c = document.querySelector(".delimiter-mask"),
        s = document.querySelector(".custom-delimiter-mask"),
        i = document.querySelector(".prefix-mask");

    // Credit card mask
    if (t) {
        new Cleave(t, {
            creditCard: true,
            onCreditCardTypeChanged: function(e) {
                var cardTypeElement = document.querySelector(".card-type");
                cardTypeElement.innerHTML = (e && e !== "unknown") 
                    ? '<img src="' + assetsPath + 'img/icons/payments/' + e + '-cc.png" height="20"/>'
                    : "";
            }
        });
    }

    // Phone number mask
    if (r) {
        new Cleave(r, {
            phone: true,
            phoneRegionCode: "US"
        });
    }

    // Date mask
    if (a) {
        new Cleave(a, {
            date: true,
            delimiter: "-",
            datePattern: ["Y", "m", "d"]
        });
    }

    // Time mask
    if (n) {
        new Cleave(n, {
            time: true,
            timePattern: ["h", "m", "s"]
        });
    }

    // Numeral mask
    if (o) {
        new Cleave(o, {
            numeral: true,
            numeralThousandsGroupStyle: "thousand"
        });
    }

    // Block mask
    if (l) {
        new Cleave(l, {
            blocks: [4, 3, 3],
            uppercase: true
        });
    }

    // Delimiter mask
    if (c) {
        new Cleave(c, {
            delimiter: "·", // This was 'Â·', corrected to the proper character
            blocks: [3, 3, 3],
            uppercase: true
        });
    }

    // Custom delimiter mask
    if (s) {
        new Cleave(s, {
            delimiters: [".", ".", "-"],
            blocks: [3, 3, 3, 2],
            uppercase: true
        });
    }

    // Prefix mask
    if (i) {
        new Cleave(i, {
            prefix: "+63",
            blocks: [3, 3, 3, 4],
            uppercase: true
        });
    }
})();

// Bootstrap MaxLength and Form Repeater Initialization
$(function() {
    var n = 2,
        o = 1;

    // MaxLength example
    var e = $(".bootstrap-maxlength-example");
    if (e.length) {
        e.each(function() {
            $(this).maxlength({
                warningClass: "label label-success bg-success text-white",
                limitReachedClass: "label label-danger",
                separator: " out of ",
                preText: "You typed ",
                postText: " chars available.",
                validate: true,
                threshold: +this.getAttribute("maxlength")
            });
        });
    }

    // Form repeater example
    var t = $(".form-repeater");
    if (t.length) {
        t.on("submit", function(e) {
            e.preventDefault();
        });

        t.repeater({
            show: function() {
                var r = $(this).find(".form-control, .form-select"),
                    a = $(this).find(".form-label");

                // Update ids and labels
                r.each(function(e) {
                    var t = "form-repeater-" + n + "-" + o;
                    $(r[e]).attr("id", t);
                    $(a[e]).attr("for", t);
                    o++;
                });
                n++;
                $(this).slideDown();
            },
            hide: function(e) {
                $(this).slideUp(e);
                // if (confirm("Are you sure you want to delete this element?")) {
                // }
            }
        });
    }
});
