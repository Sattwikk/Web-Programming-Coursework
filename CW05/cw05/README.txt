CW-05 - JS Form Validation
Sattwik Bhattacharjee | CSC 6370 Web Programming | Fall 2026 | Due 11/21/2026

FILES
  index.html  - form (ID, First Name, Last Name, Add button)
  style.css   - layout, red error state, green success state
  script.js   - all validation logic (no inline onclick handlers)

REQUIREMENTS MET
  1. Form: ID, First Name, Last Name text fields and an "Add" button.
  2. Alert box: errors go into an array; a for-loop numbers them and shows
     them in sequence in one alert.
  3. Red text above each field with a missing/invalid value (innerHTML),
     plus a red border on the input (DOM classList).
  4. Smart logic: every field is checked on each click, and warnings show
     only for the fields that are wrong; correct fields are cleared.
  5. Success: values show below the form, then the form is cleared.
  6. Only the last entry is shown: the output is replaced on each Add.

GRADUATE EXTRAS
  - Whitespace-only input counts as missing (trim()).
  - ID must be numeric; names allow letters, spaces, ' and - only.
  - Live feedback: a flagged field re-checks as you type and on blur, and
    stale messages disappear as soon as the field is fixed.
  - Accessibility: <label for>, aria-describedby, aria-invalid, aria-live
    error summary; focus moves to the first bad field.
  - Enter key works like Add (no page reload).

innerHTML vs DOM
  innerHTML is used only for text the script writes itself (error messages,
  error summary). The success output contains what the user typed, so it is
  built with createElement + textContent. That way input such as
  <img src=x onerror=alert(1)> is shown as text instead of being run (XSS).

CODD URL
  https://codd.cs.gsu.edu/~sbhattacharjee6/web/cw/cw05/index.html
