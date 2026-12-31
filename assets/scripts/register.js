$(function() {
  const $form = $("#register-form");
  const taken = {};
  const $input = $('#email');
  const input = $input[0];

  const isValidEmail = input.value.trim() !== '' && input.checkValidity();

  function check(input) {
    const value = input.value.trim();
    let message = "";
    if (!value) message = "This field is required.";
    else if (input.id === "email" && isValidEmail) message = "Enter a valid email address.";
    else if (input.id === "password" && input.value.length < 8) message = "Use at least 8 characters.";
    else if (input.id === "confirm" && input.value !== $("#password").val()) message = "Passwords do not match.";
    else if (taken[input.id] === value) message = "Already in use.";
    input.setCustomValidity(message);
    $("#" + input.id + "-error").text(message);
    return !message;
  }

  $form.find("input").on("change", function() {
    const input = this;
    const value = input.value.trim();
    if (!check(input) || (input.id !== "email" && input.id !== "ins_id")) return;
    $.getJSON("ajax/check_user.php", { field: input.id, value: value }).done(function(res) {
      if (!res.available) {
        taken[input.id] = value;
        check(input);
      }
    });
  });

  $form.on("submit", function(event) {
    const invalid = $form.find("input").toArray().filter((input) => !check(input));
    if (invalid.length) {
      event.preventDefault();
      invalid[0].focus();
    }
  });
});
