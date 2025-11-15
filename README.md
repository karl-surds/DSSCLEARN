# Qaesys LMS - React Frontend

This is the React frontend for the Qaesys Learning Management System, converted from the original Laravel Blade templates to a modern React application with TypeScript.

## Features

- **Modern React Architecture**: Built with React 18, TypeScript, and Vite
- **State Management**: Redux Toolkit for global state management
- **UI Framework**: Material-UI (MUI) for consistent and beautiful components
- **Authentication**: JWT-based authentication with Laravel Sanctum
- **Routing**: React Router for client-side navigation
- **API Integration**: Axios-based API client with automatic token refresh
- **Responsive Design**: Mobile-first approach with Material-UI breakpoints

## Modules

### 1. Learning Management System (LMS)
- Course management and enrollment
- Module and lesson organization
- Quiz system with real-time tracking
- Student progress analytics
- Grade management

### 2. AACCUP Accreditation
- Activity management for different accreditation levels
- Area and criteria organization
- Evidence submission and approval
- Progress tracking
- Multi-role access (Admin, Uploader, Evaluator)

### 3. Reclassification System
- Rank management
- Evaluation areas and criteria
- Score calculation with formulas
- Leap settings and calculations
- Matrix management

## Tech Stack

- **Frontend**: React 18, TypeScript, Vite
- **State Management**: Redux Toolkit
- **UI Framework**: Material-UI (MUI)
- **Routing**: React Router DOM
- **HTTP Client**: Axios
- **Form Handling**: React Hook Form
- **Notifications**: React Toastify
- **Icons**: Material Icons

## Getting Started

### Prerequisites

- Node.js 18+ 
- npm or yarn
- Laravel backend running on port 8000

### Installation

1. Install dependencies:
```bash
npm install
```

2. Start the development server:
```bash
npm run dev
```

3. Open your browser and navigate to `http://localhost:3000`

### Building for Production

```bash
npm run build
```

The built files will be in the `dist` directory.

## Project Structure

```
src/
├── components/          # Reusable components
│   ├── common/         # Common components (LoadingSpinner, etc.)
│   └── layout/         # Layout components (Sidebar, Notifications)
├── hooks/              # Custom React hooks
├── layouts/            # Page layouts (AuthLayout, DashboardLayout)
├── pages/              # Page components
│   ├── auth/           # Authentication pages
│   ├── dashboard/       # Dashboard pages
│   ├── lms/            # LMS pages
│   ├── aaccup/         # AACCUP pages
│   ├── reclassification/ # Reclassification pages
│   └── profile/        # Profile pages
├── services/           # API services
│   └── api/            # API client and endpoints
├── store/              # Redux store
│   └── slices/         # Redux slices
├── types/              # TypeScript type definitions
└── main.tsx            # Application entry point
```

## API Integration

The frontend communicates with the Laravel backend through RESTful APIs:

- **Authentication**: `/api/auth/*`
- **LMS**: `/api/lms/*`
- **AACCUP**: `/api/aaccup/*`
- **Reclassification**: `/api/reclassification/*`
- **Users**: `/api/users/*`

## Authentication Flow

1. User logs in with email/password
2. Backend returns JWT token
3. Token is stored in localStorage
4. Token is automatically included in API requests
5. Token is refreshed automatically when expired
6. User is redirected to login on authentication failure

## State Management

The application uses Redux Toolkit for state management with the following slices:

- **auth**: User authentication and profile
- **lms**: Learning management system data
- **aaccup**: AACCUP accreditation data
- **reclass**: Reclassification system data
- **ui**: UI state (sidebar, theme, notifications)

## Development

### Available Scripts

- `npm run dev` - Start development server
- `npm run build` - Build for production
- `npm run preview` - Preview production build
- `npm run lint` - Run ESLint
- `npm run type-check` - Run TypeScript type checking

### Code Style

- Use TypeScript for all components
- Follow Material-UI design patterns
- Use Redux Toolkit for state management
- Implement proper error handling
- Use React Hook Form for form handling
- Use React Query for server state management

## Deployment

The React application can be deployed to any static hosting service:

1. Build the application: `npm run build`
2. Upload the `dist` directory to your hosting service
3. Configure your web server to serve the React app
4. Ensure the Laravel backend is accessible from the frontend

## Contributing

1. Follow the existing code style
2. Write TypeScript for all new components
3. Add proper error handling
4. Test your changes thoroughly
5. Update documentation as needed

## License

This project is part of the Qaesys LMS system. All rights reserved.