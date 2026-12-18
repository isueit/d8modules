# PTC Class Series

Submodule of Smartsheet API. Creates the PTC Class Series content type and keeps it in
sync with the "PTC Caregiver Class Series (2021-present)" Smartsheet.

Settings (workshop descriptions, sheet ID, minimum row count) are at
`/admin/config/services/ptc_class_series_settings`, and need the "Administer PTC Class
Series" permission. The token, sync frequency and Sync now are on the Smartsheet API
settings page.

Each class series is matched to its Smartsheet row by row ID, which is stored in
`field_ptc_row_id`. Rows are created, updated only when their values change, and
unpublished when they no longer belong on the website.

A row is published when:

- "Add to PTC Website" is not "No, thanks" (blank counts as yes), and
- its End Date (or Start Date, if there's no End Date) is today or later, or
- for Cancelled or Postponed classes, its Start Date is today or later.

Each class is one of three workshops (`field_ptc_workshop`): Caregivers of Adults,
Caregivers of Children, or Managing Stress Workshop. It comes from the Length column,
or from Audience when Length is blank, since a Managing Stress Workshop can list either
audience. Each workshop's description is edited on the PTC Class Series settings page
and shown on every class page for that workshop. The sheet's per-class "Class
Description" column goes in the Other Information field.

The sheet only has Start and End Dates, so Class Dates (`field_ptc_session_dates`) is
worked out from them. Class series meet once a week on the Start Date's day of the week,
for 6 weeks, and a Managing Stress Workshop is one session. When the End Date isn't the
6th week (a week was skipped for a holiday, or a date is off), Class Dates is left empty
and the page only shows the Start and End Dates. Guessing which week was skipped would
risk listing a wrong date.

Class Series Time is typed by hand, so the sync reformats it, ex: "10am-12noon" becomes
"10:00 a.m. – 12:00 p.m." and "1-2:30" becomes "1:00 – 2:30 p.m.". When a.m. or p.m. is
left off, 7 to 11 is taken as morning and 12 to 6 as afternoon. Times that can't be read,
or that would run over 4 hours, are shown as entered. "Standard" is dropped from the
time zone (Central Standard Time becomes Central Time), since the sheet uses it all year.

## Class Leader Training

Class Leader Trainings come from a second sheet, "PTC Class Leader Training Event
Confirmation Form", and are synced into the same content type with the workshop set to
Class Leader Training (`training`), so they lay out like a class series and can be
listed separately by filtering on workshop. Its sheet ID and minimum row count are on the
same settings page; leave the sheet ID empty to stop syncing trainings. Each sheet only
creates, updates and unpublishes its own nodes.

A training is published when its Status is "Not Yet Started", and otherwise by the same
rules as a class series ("Add to PTC Website?" isn't "No, thank you", and it hasn't ended).
A training meets every day from its Begin Date to its End Date, so Class Dates is each of
those days, and the session length (ex: 3 hours) is worked out from Class Time, which can
run up to 10 hours for in-person trainings. "Restricted to which group?" and "Comment" go in
the organizer's note. "Host Organization" goes in Sponsoring Organization
(`field_ptc_host`), shown at the bottom of About This Class. Private trainings are listed when they're marked
for the website. Virtual training titles include the host's state, since two can start
on the same day.

The "Past or Current Class Series" column isn't used. It's a `TODAY()` formula
that Smartsheet only recalculates when someone opens the sheet.

Smartsheet is the source of truth, so edits made to synced fields in Drupal are
overwritten on the next sync. If a column used by the sync is renamed in
Smartsheet, the sync stops and logs which columns are missing.

Uninstalling this module deletes all PTC Class Series content, along with its content
type, fields and vocabularies. The content can be recreated from Smartsheet.
