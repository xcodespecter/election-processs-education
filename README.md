# Election Assistant Web Application

A full-stack web application designed to guide users through the election process step-by-step. Built with Vanilla PHP for the backend API and HTML/Tailwind CSS/JavaScript for the frontend.

## Features
- **Interactive Timeline**: Visualizes exactly 8 major stages of the election process.
- **Search & Filter**: Find specific stages by title or guide names, and filter by category (Pre-Election, Election Day, etc.).
- **Informational Break**: Includes a dedicated "Awareness Campaign Break" spanning a 60-minute interval.
- **Guide Profiles**: Each stage lists assigned officials/guides with their roles and dummy LinkedIn profiles.
- **Assistant Chatbot**: A small, interactive widget to answer common FAQs regarding the election process.
- **Modern UI**: Dark mode, glassmorphism, responsive design, and smooth CSS animations.

## Tech Stack
- **Backend**: Vanilla PHP (JSON API)
- **Frontend**: HTML5, Vanilla JavaScript, Tailwind CSS (via CDN)
- **Styling**: Custom CSS for glassmorphism and animations (`assets/css/style.css`)

## Project Structure
```
.
├── api/
│   └── stages.php       # PHP endpoint serving dummy data & handling filters
├── assets/
│   ├── css/
│   │   └── style.css    # Custom styles, variables, and animations
│   └── js/
│       └── app.js       # Frontend logic: fetching data, rendering UI, chatbot
├── index.php            # Main layout and SPA container
├── README.md            # Project documentation
```

## Setup & Local Development

To run this project locally, you need PHP installed on your machine.

1. **Clone/Navigate to the directory**:
   ```bash
   cd /path/to/election-assistant
   ```

2. **Start the PHP Built-in Web Server**:
   ```bash
   php -S localhost:8000
   ```

3. **View the Application**:
   Open your browser and navigate to `http://localhost:8000`.

## Modifying Data

To change the dummy data (election stages, dates, guides), open `api/stages.php`.
You will find a PHP array named `$stages`. Simply edit the values, add new guides, or change the `start_date` and `end_date` (ensure they are in ISO 8601 format: `YYYY-MM-DDTHH:MM:SS`).

## Extending Features

- **Adding a real Database**: Currently, `api/stages.php` uses an array. You can connect it to a MySQL/PostgreSQL database using PDO or MySQLi, replacing the `$stages` array with a `SELECT * FROM stages` query.
- **Advanced Chatbot**: The chatbot in `app.js` is currently hardcoded with basic FAQs. You can extend this by creating a new PHP endpoint (e.g., `api/chat.php`) and calling an AI API (like OpenAI) to process dynamic questions.

## Deployment Instructions

Since this application uses standard PHP, it can be deployed on almost any web hosting platform.

### Option 1: Shared Hosting (cPanel/HostGator/Bluehost)
1. Zip the entire project folder.
2. Upload the zip file via your host's File Manager to the `public_html` directory.
3. Extract the files.
4. The application will be live immediately at your domain.

### Option 2: Cloud Platform (Render / Heroku)
To deploy on a platform like Render:
1. Push this code to a GitHub repository.
2. Go to [Render.com](https://render.com) and create a new "Web Service".
3. Connect your GitHub repository.
4. Choose `PHP` as the environment.
5. Render will automatically detect `index.php` and serve the application.

### Option 3: VPS (DigitalOcean / AWS / Linode)
1. Provision a server with Ubuntu.
2. Install Nginx and PHP-FPM (`sudo apt install nginx php-fpm`).
3. Configure your Nginx site block to point the root to this project folder.
4. Restart Nginx.
