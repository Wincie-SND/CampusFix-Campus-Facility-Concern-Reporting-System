# CampusFix

CampusFix is a Laravel facility concern reporting system for students, guests, faculty, and university staff. Students and guests can submit and track their own reports; faculty can do that and review all reports; staff can review and update all reports.

## Run locally

The project is set up to use its included SQLite database, so the app can run with one command from this folder:

```powershell
php artisan serve
```

Open <http://127.0.0.1:8000>. Tailwind CSS is prebuilt in `public/css/campusfix.css`, so no Node, npm, internet connection, or Vite build is needed to run the app.

### Demo staff administrator

- Email: `campusfixws@gmail.com`
- Password: `CampusFix123!`

This account has the `staff` type and can review and update all reports.

- Staff test account: `staff@campusfix.test` / `StaffFix123!`

### Demo reporting accounts

Students and guests can submit and track their own reports:

- `student1@campusfix.test` / `StudentFix123!`
- `student2@campusfix.test` / `StudentFix123!`
- `student3@campusfix.test` / `StudentFix123!`
- `guest@campusfix.test` / `GuestFix123!`

### Demo faculty account

- Email: `eladnivek106@gmail.com`
- Password: `FacultyFix123!`

Faculty can submit and track their own reports, and also review and update all reports.

Run `php artisan migrate --seed` to apply role updates and create the demo accounts. They are also included in the Laragon SQL import. Public registration is available for students and guests; faculty and staff accounts are provisioned by the university because they have report review privileges. The demo staff administrator password and email can be changed in `.env` before seeding a new database.

## Laragon MySQL database

The `campusfix` MySQL database has also been created in the local Laragon MySQL 8.4 data directory. Its repeatable schema/import file is `database/campusfix-laragon.sql`. To use it, start Laragon's MySQL service and set the database values from `.env.laragon.example` in `.env`, keeping the same `APP_KEY` from your local `.env`. The app can still be started with `php artisan serve` once the Laragon MySQL service is running.

If you create a fresh MySQL schema instead of using the prepared one, set `DB_CONNECTION=mysql` and `DB_DATABASE=campusfix` in `.env`, then run `php artisan migrate --seed` once.

## Gmail API email setup

CampusFix sends account email through the same Gmail API mail transport as MovieREV.

For local development, use the localhost URL from `.env.example` (the default `php artisan serve` address is `http://127.0.0.1:8000`) and set `APP_ENV=local` and `APP_DEBUG=true` in your ignored `.env`. The Gmail API call runs from the Laravel backend using the refresh token, so CampusFix does not need its own Google OAuth callback URL. The OAuth Playground redirect URI below is only used when creating the refresh token.

1. In Google Cloud, create a project, enable the Gmail API, and configure the OAuth consent screen.
2. Create a Web application OAuth client and add `https://developers.google.com/oauthplayground` as an authorized redirect URI if using OAuth Playground.
3. In [Google OAuth 2.0 Playground](https://developers.google.com/oauthplayground), choose **Use your own OAuth credentials**, enter the OAuth client values, request `https://www.googleapis.com/auth/gmail.send`, and authorize the account that will send CampusFix mail.
4. Exchange the authorization code for tokens and copy the refresh token into `.env` with the client ID and secret:

```dotenv
MAIL_MAILER=gmail-api
MAIL_FROM_ADDRESS=your-authorized-gmail-address
MAIL_FROM_NAME=CampusFix
GMAIL_API_CLIENT_ID=your-client-id
GMAIL_API_CLIENT_SECRET=your-client-secret
GMAIL_API_REFRESH_TOKEN=your-refresh-token
```

`MAIL_FROM_ADDRESS` must be the authorized Gmail account or one of its configured send-as aliases. Keep the client secret and refresh token private, and never commit `.env`. For local development, set `APP_URL=http://127.0.0.1:8000` so verification and password-reset links return to your local app. For deployment, set the server's own environment to `APP_ENV=production`, `APP_DEBUG=false`, and `APP_URL=https://your-production-domain`; configure the Gmail values there as server environment variables. The deployment workflow excludes `.env` files, so the local settings are not uploaded. After changing environment values, run `php artisan config:clear`; if Docker loads these values from Compose, recreate the app container.

New accounts receive a signed email verification link, forgot-password requests receive a password-reset link, and email/password changes use a six-digit code that expires after 10 minutes and allows five attempts. Resend and verification endpoints are rate limited. The migration grandfathers accounts that existed before verification was added; new public registrations must verify their address before accessing the reporting workspace. Google classifies `gmail.send` as a sensitive OAuth scope. If the OAuth consent screen is external and remains in Testing, Google refresh tokens expire after seven days; review Google's [Gmail API scopes](https://developers.google.com/workspace/gmail/api/auth/scopes) and [OAuth refresh-token rules](https://developers.google.com/identity/protocols/oauth2) before deployment.

## Scope

- Student, guest, faculty, and staff account roles
- Student and guest registration and sign-in
- Gmail API email verification, password reset, and account-change verification
- Facility concern reports with a title, category, building, location, description, and optional JPG, PNG, or WebP photo
- Reporter report list, reference number, status tracking, and reviewer notes
- Staff and faculty report search and status updates: Pending, In Progress, or Resolved
- No GPS tracking, staff dispatch, repair scheduling, or real-time notifications
