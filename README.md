# HOTEL‑BMS (BlueSky Hotel Booking Management System)


## Features
- Rooms listing with images, pricing, and details
- Booking flow with validation and success page
- User registration and login
- Contact page for enquiries
- Admin area for managing rooms and bookings



### Public Pages
- Home: `main/index.php`
- Rooms listing: `main/rooms.php`
- Register: `main/register.php`
- Login: `main/login.php`
- Contact: `main/contact.php`

### Booking
1. Visit `main/rooms.php` and click “Book Now” on a room.
2. You’ll be taken to `main/book.php?id=<ROOM_ID>`.
3. Fill in your booking details and submit.
4. On success, you will be redirected to `main/success.php` with a summary.

Example link to a booking page from a room card:
```php
<a href="book.php?id=<?= $room['id']; ?>" class="btn">Book Now</a>
```


### Admin Area
- Admin dashboard and tools are under `admin/`.
- Depending on your setup, you may need to add authentication/authorization enforcement in admin pages.

## Development
- Folder structure highlights:
  - `main/` – Public pages (rooms, booking, auth, contact)
  - `admin/` – Admin pages
  - `includes/` – Shared includes (`db.php`, header/footer, auth actions)
  - `assets/` – Static assets (images, CSS/JS, tests)
  - `css/` – Global styles
- Local testing: Start the PHP dev server and browse pages under `/main/`.
- Basic UI tests: Open `assets/tests/password-toggle.test.html` in your browser to verify the password toggle behavior and accessibility attributes.

## Contribution Guidelines
We welcome contributions that improve functionality, accessibility, performance, and maintainability.
- Fork the repository and create a feature branch (`feature/your-change`).
- Keep changes focused; avoid unrelated modifications.
- Prefer prepared statements (`mysqli` or `PDO`) for any new database queries.
- Maintain consistent naming and formatting (align with existing code style).
- Test locally and ensure no regressions in booking/auth/contact flows.
- Submit a pull request describing the changes and rationale.

## License
This project is licensed under the MIT License. You are free to use, modify, and distribute this software with attribution.

```
MIT License

Copyright (c) 2025 BlueSky Hotel

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all
copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
SOFTWARE.
```

## Support
For help, feature requests, or bug reports, please contact:
- Email: `ukpaik45@gmail.com`
- Alternatively, open an issue in the repository.

## Troubleshooting
- Server not reachable (`ERR_CONNECTION_REFUSED`): Ensure your local server is running (Apache in XAMPP or the PHP dev server command above).
- Blank success page after booking: Confirm `main/success.php` is reachable and not including `book.php`. The success page should be a standalone render.
- Warnings on `book.php`: Ensure you are booking with a valid `id` present in the `rooms` table. Invalid IDs render a friendly error and link back to `rooms.php`.
