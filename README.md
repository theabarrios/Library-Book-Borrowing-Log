```
TITLE: LIBRARY-BOOK BORROWING-LOG
```

**GROUP MEMBERS: THEA PEARL L. BARRIOS, CRYSTAL BEA B. SEVILLA, PRINCE DANIEL L. MORAN**

## SETUP INSTRUCTION

### 1. Clone the Repository
Open terminal and run:
```
https://github.com/theabarrios/Library-Book-Borrowing-Log
```

### 2. Install Dependencies
```
cd repo-name
```

### 3. Configure Environment File
Create a `.env` file in the project root directory.

Edit the following configurations:
```
APP_NAME=Laravel
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=library_log
DB_USERNAME=postgres
DB_PASSWORD=your_password
```
**NOTE:** Replace DB_PASSWORD `your_password` with your own PostgreSQL password. Make sure you also have created a database in PostgreSQL to be used by `DB_DATABASE=`

```
Generate the application key:

php artisan key:generate
```

### 4. Run Migration and Seeders
```
php artisan migrate --seed
```

### 5. Start Server
```
php artisan serve
```

then open a browser and enter: [http://127.0.0.1:8000](http://127.0.0.1:8000)

## Screenshots of Each Main Page

### 1. Books page
![alt text](screenshots/booksPage.png)

### 2. Borrow Form
![alt text](screenshots/borrowBook.png)

### 3. Borrowings page 
![alt text](screenshots/borrowingLog.png)
