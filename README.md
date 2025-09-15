# Express.js Server with CORS Support and MySQL

A basic Express.js server with CORS support, MySQL integration, and sample API routes.

## Features

- Express.js server setup
- CORS support
- MySQL database integration
- JSON body parsing
- Sample API routes
- Error handling middleware
- Environment variable configuration

## Prerequisites

- Node.js (v14 or higher)
- npm (Node Package Manager)
- MySQL Server (v5.7 or higher)

## Installation

1. Clone the repository
2. Install dependencies:
   ```bash
   npm install
   ```
3. Create a `.env` file in the root directory with the following content:
   ```
   PORT=3000
   NODE_ENV=development
   DB_HOST=localhost
   DB_USER=root
   DB_PASSWORD=your_password
   DB_NAME=express_db
   ```
4. Set up the database:
   - Log in to MySQL:
     ```bash
     mysql -u root -p
     ```
   - Run the database schema:
     ```bash
     mysql -u root -p < database.sql
     ```

## Running the Server

Development mode (with auto-reload):
```bash
npm run dev
```

Production mode:
```bash
npm start
```

## API Endpoints

- `GET /`: Welcome message
- `GET /api/items`: Get all items from the database
- `POST /api/items`: Create a new item in the database
  - Request body: `{ "name": "Item name" }`

## Error Handling

The server includes basic error handling middleware that will catch any unhandled errors and return a 500 status code with an error message.

## Database Schema

The application uses a simple `items` table with the following structure:
- `id`: Auto-incrementing primary key
- `name`: Item name (VARCHAR)
- `created_at`: Timestamp of creation
- `updated_at`: Timestamp of last update 