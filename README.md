# EDUCENTER - E-Learning Platform

A comprehensive e-learning platform built with Symfony 6.4, designed to provide an accessible and high-quality online education experience. EDUCENTER enables students, teachers, and administrators to collaborate in a modern, feature-rich learning environment.

## 🎯 Features

### Core Functionality
- **Course Management**: Create, manage, and organize courses with chapters
- **User Management**: Multi-role system (Admin, Teacher, Student)
- **Authentication & Authorization**: Secure login system with role-based access control
- **Google OAuth Integration**: Easy sign-in with Google accounts
- **Payment Integration**: Stripe payment processing for course enrollment
- **Event Management**: Create and manage educational events
- **Evaluation System**: Assessments and evaluations for courses
- **Comment System**: Interactive discussions and feedback
- **Task Management**: Assign and track tasks for students
- **Participation Tracking**: Monitor student engagement and participation

### Technical Features
- **Modern Symfony Framework**: Built on Symfony 6.4
- **Doctrine ORM**: Database abstraction layer
- **Database Migrations**: Version-controlled database schema
- **Responsive Design**: Mobile-friendly interface
- **Pagination**: Efficient content browsing with KNP Paginator
- **Real-time Updates**: Mercure integration for live updates
- **Asset Management**: Modern asset mapping system
- **Form Validation**: Comprehensive form handling and validation

## 🛠️ Tech Stack

- **PHP**: >= 8.1
- **Symfony**: 6.4.*
- **Doctrine**: ORM 3.3, DBAL 3
- **Database**: MySQL/PostgreSQL (via Doctrine)
- **Frontend**: Twig templates, Bootstrap
- **Payment**: Stripe PHP SDK
- **OAuth**: Google OAuth2 Client
- **Testing**: PHPUnit

## 📋 Prerequisites

Before you begin, ensure you have the following installed:
- PHP >= 8.1
- Composer
- Symfony CLI (recommended)
- MySQL/PostgreSQL database
- Node.js and npm (for frontend assets)
- Git

## 🚀 Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/med697/E-Learning-Platform.git
   cd E-Learning-Platform
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Configure environment**
   ```bash
   cp .env .env.local
   ```
   Edit `.env.local` and configure:
   - Database connection (DATABASE_URL)
   - Google OAuth credentials
   - Stripe API keys
   - Mailer configuration
   - Other necessary environment variables

4. **Set up the database**
   ```bash
   php bin/console doctrine:database:create
   php bin/console doctrine:migrations:migrate
   ```

5. **Install frontend assets**
   ```bash
   npm install
   npm run build
   ```

6. **Clear and warm up the cache**
   ```bash
   php bin/console cache:clear
   ```

7. **Run the development server**
   ```bash
   symfony server:start
   ```
   Or with PHP built-in server:
   ```bash
   php -S localhost:8000 -t public
   ```

## 🗂️ Project Structure

```
PIsymfony/
├── assets/              # Frontend assets (JavaScript, CSS)
├── bin/                 # Executable files
├── config/              # Configuration files
├── migrations/          # Database migrations
├── public/              # Web root directory
├── src/
│   ├── Controller/      # Application controllers
│   ├── Entity/          # Doctrine entities
│   ├── Repository/      # Doctrine repositories
│   ├── Security/        # Security components
│   └── ...
├── templates/           # Twig templates
├── tests/               # Test files
└── var/                 # Cache and logs
```

## 👥 User Roles

- **Admin**: Full system access, user management, platform configuration
- **Teacher**: Create and manage courses, chapters, evaluations, and events
- **Student**: Enroll in courses, participate in events, submit evaluations

## 🔐 Security

The platform implements:
- CSRF protection on forms
- Password hashing
- Role-based access control
- Secure session management
- Remember me functionality
- OAuth2 authentication

## 📝 Configuration

### Database
Configure your database connection in `.env.local`:
```
DATABASE_URL="mysql://user:password@127.0.0.1:3306/educenter?serverVersion=8.0.32&charset=utf8mb4"
```

### Google OAuth
Set up Google OAuth credentials in your `.env.local`:
```
GOOGLE_CLIENT_ID=your_client_id
GOOGLE_CLIENT_SECRET=your_client_secret
```

### Stripe
Configure Stripe API keys:
```
STRIPE_SECRET_KEY=your_secret_key
STRIPE_PUBLISHABLE_KEY=your_publishable_key
```

## 🧪 Testing

Run the test suite:
```bash
php bin/phpunit
```

## 📦 Docker Support

The project includes Docker Compose configuration:
```bash
docker-compose up -d
```

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

## 📄 License

This project is proprietary software.

## 👨‍💻 Author

**med697**
- GitHub: [@med697](https://github.com/med697)

## 🙏 Acknowledgments

- Symfony framework community
- All contributors and open-source libraries used in this project

---

**EDUCENTER** - *Votre avenir brillant est notre mission* 🎓
