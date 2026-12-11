# SPMS Test Plan

The full test plan will be expanded as each feature is implemented. Initial setup checks:

| ID | Test | Expected result | Type |
|---|---|---|---|
| T01 | Open the landing page | SPMS home page appears | Happy path |
| T02 | Open the DB test route with MySQL running | Success message appears | Happy path |
| T03 | Open an unknown route | HTTP 404 and not-found message | Failure path |
| T04 | Stop MySQL and open DB test route | Generic database error appears; details go to server log | Failure path |
| T05 | Import schema.sql into an empty MySQL server | Five tables are created | Happy path |
| T06 | Import seed.sql after schema.sql | Five categories are inserted | Happy path |
