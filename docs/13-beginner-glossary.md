# 13 - Beginner Glossary

This glossary explains common ERP and development terms in simple English.

## ERP Terms

ERP:

- A system that connects business work such as sales, purchases, stock, workers, accounts, and reports.

Invoice:

- A bill given to a customer.

Purchase entry:

- A record of stock bought from a supplier.

Sales return:

- When a customer returns sold goods.

Purchase return:

- When goods are returned to the supplier.

Party:

- A shared word for customer, supplier, or partner.

Ledger:

- A list of debit and credit movements for a party or account.

Debit and credit:

- Accounting sides used to record money movement. A journal entry must balance, meaning total debit equals total credit.

Trial balance:

- A report that checks whether total debits and credits match.

Profit and loss:

- A report showing income, expenses, and profit or loss.

Balance sheet:

- A report showing assets, liabilities, and equity.

Cash flow:

- A report showing cash coming in and going out.

Fiscal year:

- The accounting year used for reports and closing books.

Batch:

- A group of product stock received together, often with a batch number or expiry date.

Stock movement:

- A permanent record of stock going in or out.

Stock adjustment:

- A manual stock correction with a required reason.

Audit log:

- A record of who changed what and when.

## Technical Terms

Frontend:

- The screens users see and click.

Backend:

- The server code that stores data, checks permissions, and runs business rules.

API:

- A structured way for frontend and backend to talk.

REST:

- An API style that uses URLs and HTTP methods such as GET, POST, PUT, DELETE.

Controller:

- Laravel class that receives API requests and returns responses.

Service:

- Laravel class where business workflow logic lives.

Repository:

- Laravel class that keeps reusable database queries.

Form Request:

- Laravel class that validates request input.

Resource:

- Laravel class that shapes API output.

Policy:

- Laravel class that decides whether a user can do an action.

Migration:

- Laravel file that creates or changes database tables.

Seeder:

- Laravel file that inserts starting data like roles and admin user.

Model:

- Laravel class that represents a database table.

React component:

- A reusable piece of frontend UI.

Hook:

- A reusable frontend function for data, state, or behavior.

Axios:

- A library used by the frontend to call the API.

React Query:

- A library that manages server data loading, caching, and errors.

Zustand:

- A small frontend store for shared state.

Zod:

- A validation library used for frontend forms.

Tailwind CSS:

- A styling system using small utility classes.

Docker:

- A way to run the app and its services in containers.

PostgreSQL:

- The main database that stores ERP records.

Redis:

- A fast service used for queues and cache.

Queue:

- A background work line. Slow tasks like large exports can run there.

Cache:

- Temporary storage that helps repeated data load faster.

VPS:

- A rented server where the production app can run.

Nginx:

- A web server that receives browser traffic and sends it to the app.

CI:

- Automated checks that run tests and builds before code is accepted.

GitHub Actions:

- GitHub's automation system for running tests, builds, scans, and deployments.

Pull request:

- A review request to merge branch changes into another branch, usually `staging` or `main`.

Branch protection:

- GitHub rules that stop unsafe changes from entering important branches unless required checks and reviews pass.

CodeQL:

- GitHub code scanning that looks for security problems in supported languages.

Dependabot:

- GitHub automation that opens pull requests for dependency updates and security fixes.

GitHub environment:

- A protected deployment target such as `staging` or `production` with its own secrets and approval rules.

Design token:

- A named design value such as a color, spacing size, or border radius. Tokens keep the app consistent and make themes easier.

Theme:

- The visual style of the app, such as light mode, dark mode, company colors, and logo.

Density:

- How compact or spacious the screen is. Dense tables show more rows; comfortable tables are easier for new users.

Custom field:

- An extra field a business adds without changing the main code, such as customer area or product shelf location.

Report builder:

- A tool that lets users choose report filters, columns, grouping, and saved views.

License:

- A permission to use the software for a time period, plan, or customer.

Subscription:

- A recurring paid plan, usually monthly or yearly.

SaaS:

- Software as a Service. The app is hosted online and customers pay to use it.

Tenant:

- One customer account inside a SaaS system.

SLI:

- Service Level Indicator. A measurement such as uptime, error rate, or response time.

SLO:

- Service Level Objective. A target for an SLI, such as 99.5 percent uptime.

SLA:

- Service Level Agreement. A customer agreement that may include consequences if service targets are missed.

Incident:

- A problem that reduces or stops service, such as the app going down or invoice posting failing.

Runbook:

- Step-by-step recovery instructions for a known problem.

Postmortem:

- A learning document written after an incident to explain what happened and how to prevent repeats.

Compliance readiness:

- Preparing controls, logs, evidence, and processes for future audits or customer trust reviews.

## Project-Specific Rules In Simple Words

DRY:

- Do not repeat yourself. If the same code appears twice, consider a shared component, hook, service, or helper.

Thin controller:

- A controller should not do calculations. It should call a service.

Money in paisas:

- Store `125000` for Rs 1,250.00. Format it as rupees only when showing it to users.

Soft delete:

- Mark a record as deleted without removing it from the database.

Audit everything important:

- If an action affects money, stock, settings, or users, record who did it.

Configurable enterprise:

- Start simple for a local shop, but design the code so larger business features can be added later.

Reputation-conscious product:

- Software planned so customers trust it: secure, reliable, well-supported, recoverable, documented, and professionally maintained.

Idempotency:

- A safety rule where repeating the same request does not create duplicate business records. For example, clicking "Post invoice" twice should not create two posted invoices.

Request id:

- A unique label for one API request. It helps support connect a user problem to logs.

Correlation id:

- A shared tracking label used across an API request, background job, log, and audit record.

Rollback:

- Returning the app to the previous working version after a bad release.

Restore verification:

- Testing that a backup can actually be restored and read. A backup is not trusted until restore verification works.

Production gate:

- A required check before release, such as tests, backup, security, deployment, and Handler summary.
