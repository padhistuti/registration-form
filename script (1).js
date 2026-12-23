$(function () {
  const rules = {
    name:    [/^[A-Za-z][A-Za-z .'-]{1,59}$/, "Enter your name using letters only."],
    email:   [/^[^\s@]+@[^\s@]+\.[^\s@]+$/, "Enter a valid email address."],
    phone:   [/^[6-9]\d{9}$/, "Enter a 10-digit mobile number starting with 6-9."],
    dob:     [/^\d{4}-\d{2}-\d{2}$/, "Select your date of birth."],
    course:  [/.+/, "Select a course."],
    address: [/\S{2,}/, "Enter your address."]
  };

  function showError($field, message) {
    $field.addClass("invalid").after($("<span class='error'>").text(message));
  }

  function validate() {
    $(".error").remove();
    $(".invalid").removeClass("invalid");
    let ok = true;
    $.each(rules, function (id, rule) {
      const $f = $("#" + id);
      if (!rule[0].test($.trim($f.val()))) { showError($f, rule[1]); ok = false; }
    });
    if (!$("input[name=gender]:checked").length) {
      showError($("fieldset"), "Select a gender.");
      ok = false;
    }
    return ok;
  }

  $("#regForm").on("submit", function (e) {
    e.preventDefault();
    $("#result").empty();
    if (!validate()) return;

    const $btn = $("button").prop("disabled", true);
    $.post("submit.php", $(this).serialize())
      .done(function (html) {
        $("#result").html(html);
        $("#regForm")[0].reset();
      })
      .fail(function (xhr) {
        $("#result").html(xhr.status === 422 ? xhr.responseText
          : "<p class='fail'>Could not submit. Please try again.</p>");
      })
      .always(function () { $btn.prop("disabled", false); });
  });
});
