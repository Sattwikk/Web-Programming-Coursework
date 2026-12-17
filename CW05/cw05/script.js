/*
 * CW-05 JS Form Validation
 * Sattwik Bhattacharjee - CSC 6370 Web Programming, Fall 2026
 *
 * What it does:
 *   1. On "Add", checks ID, First Name and Last Name.
 *   2. Builds an array of errors, loops through it and shows them in sequence
 *      in ONE alert box (numbered, like the BetterVal_SimpleLogin sample).
 *   3. Puts red text ABOVE each bad field (innerHTML) and marks the input
 *      (DOM classList / aria-invalid). Only fields that are actually wrong get
 *      a warning; correct fields are cleared.
 *   4. If everything is valid, shows the values below the form (built with
 *      createElement/textContent) and clears the form. Each new Add REPLACES
 *      the previous output, so only the last entry is shown.
 *
 * innerHTML vs DOM operations:
 *   - innerHTML is used for the error messages and the error summary. Those
 *     strings are written by this script, never by the user, so it is safe.
 *   - The success display shows what the user typed, so it is built with
 *     createElement + textContent. Putting user input into innerHTML would let
 *     someone type <img src=x onerror=...> and run script (XSS).
 */

"use strict";

// Field rules in one array so validation, messages and output share one source
const FIELDS = [
  {
    id: "userId",
    label: "ID",
    outputLabel: "UserID",
    // numbers only, 1-10 digits
    pattern: /^\d{1,10}$/,
    patternMsg: "ID must contain numbers only (no letters or spaces)."
  },
  {
    id: "firstName",
    label: "First Name",
    outputLabel: "First Name",
    // letters, plus space, apostrophe or hyphen inside a name (e.g. O'Neil, Mary-Ann)
    pattern: /^[A-Za-z\u00C0-\u024F]+(?:[ '\-][A-Za-z\u00C0-\u024F]+)*$/,
    patternMsg: "First Name can only contain letters, spaces, ' or -."
  },
  {
    id: "lastName",
    label: "Last Name",
    outputLabel: "Last Name",
    pattern: /^[A-Za-z\u00C0-\u024F]+(?:[ '\-][A-Za-z\u00C0-\u024F]+)*$/,
    patternMsg: "Last Name can only contain letters, spaces, ' or -."
  }
];

const form = document.getElementById("userForm");
const addBtn = document.getElementById("addBtn");
const summary = document.getElementById("errorSummary");
const result = document.getElementById("result");

/* Returns an error message for one field, or "" if the value is fine.
   trim() means whitespace-only input counts as missing. */
function checkField(field) {
  const value = document.getElementById(field.id).value.trim();
  if (value.length === 0) {
    return field.label + " is required.";
  }
  if (!field.pattern.test(value)) {
    return field.patternMsg;
  }
  return "";
}

/* Shows or clears the red message above one field. */
function showFieldError(field, message) {
  const input = document.getElementById(field.id);
  const errorSpan = document.getElementById(field.id + "Error");

  if (message) {
    errorSpan.innerHTML = "&#9888; " + message;        // innerHTML (requirement 3)
    input.classList.add("invalid");                     // DOM operation
    input.setAttribute("aria-invalid", "true");
  } else {
    errorSpan.innerHTML = "";
    input.classList.remove("invalid");
    input.removeAttribute("aria-invalid");
  }
}

/* Loops through every error and shows them in sequence in one alert. */
function reportErrors(errors) {
  let msg = "Please fix the following before adding:\n";
  for (let i = 0; i < errors.length; i++) {
    msg += "\n" + (i + 1) + ". " + errors[i];
  }
  alert(msg);
}

/* Error summary on the page, so the list is still visible after the alert closes. */
function showSummary(errors) {
  if (errors.length === 0) {
    summary.hidden = true;
    summary.innerHTML = "";
    return;
  }
  let html = "<strong>" + errors.length + " field" +
             (errors.length > 1 ? "s need" : " needs") + " attention:</strong><ol>";
  for (let i = 0; i < errors.length; i++) {
    html += "<li>" + errors[i] + "</li>";
  }
  html += "</ol>";
  summary.innerHTML = html;
  summary.hidden = false;
}

/* Success: replace the old output with the latest values (DOM operations). */
function showResult(values) {
  result.replaceChildren();          // wipe previous entry: only the last one shows

  const heading = document.createElement("h2");
  heading.textContent = "\u2714 User added";
  result.appendChild(heading);

  const list = document.createElement("dl");
  FIELDS.forEach(function (field) {
    const dt = document.createElement("dt");
    dt.textContent = field.outputLabel + ":";
    const dd = document.createElement("dd");
    dd.textContent = values[field.id];   // textContent: user input is never parsed as HTML
    list.appendChild(dt);
    list.appendChild(dd);
  });
  result.appendChild(list);
  result.hidden = false;
}

/* Main handler for the Add button. */
function handleAdd() {
  const errors = [];
  let firstBadInput = null;

  // Check every field (not just the first bad one), so warnings appear
  // only and exactly for the fields that are wrong (requirement 4).
  FIELDS.forEach(function (field) {
    const message = checkField(field);
    showFieldError(field, message);
    if (message) {
      errors.push(message);
      if (!firstBadInput) firstBadInput = document.getElementById(field.id);
    }
  });

  showSummary(errors);

  if (errors.length > 0) {
    reportErrors(errors);
    firstBadInput.focus();           // send the user straight to the first problem
    return;
  }

  // All valid: save trimmed values, show them, clear the form
  const values = {};
  FIELDS.forEach(function (field) {
    values[field.id] = document.getElementById(field.id).value.trim();
  });
  showResult(values);
  form.reset();
  document.getElementById(FIELDS[0].id).focus();
}

/* Unobtrusive event handling: no onclick="" in the HTML. */
addBtn.addEventListener("click", handleAdd);

// Enter in any field acts like clicking Add instead of reloading the page
form.addEventListener("submit", function (event) {
  event.preventDefault();
  handleAdd();
});

// Real-time feedback: once a field has been flagged, re-check it as the user
// types, and clear its message the moment it becomes valid. On blur, check a
// field that has text in it, so mistakes show early without nagging empty fields.
FIELDS.forEach(function (field) {
  const input = document.getElementById(field.id);

  input.addEventListener("input", function () {
    if (input.classList.contains("invalid")) {
      showFieldError(field, checkField(field));
      refreshSummary();
    }
  });

  input.addEventListener("blur", function () {
    if (input.value.trim().length > 0) {
      showFieldError(field, checkField(field));
      refreshSummary();
    }
  });
});

/* Keeps the on-page summary in step with the field messages after live edits. */
function refreshSummary() {
  if (summary.hidden) return;
  const remaining = [];
  FIELDS.forEach(function (field) {
    if (document.getElementById(field.id).classList.contains("invalid")) {
      remaining.push(checkField(field));
    }
  });
  showSummary(remaining);
}
