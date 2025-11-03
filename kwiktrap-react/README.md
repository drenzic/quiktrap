# Kwiktrap React Landing Page

A modern remake of the Kwiktrap landing page built with React, Tailwind CSS, and shadcn/ui.

## Overview

This is a single-page application showcasing the Kwiktrap product - a one-piece aluminum outlet trap for storm drain catch basins. The application features a responsive design with smooth scrolling navigation and an interactive pilot request form.

## Tech Stack

- **React 19** - Modern UI library
- **Vite** - Fast build tool and dev server
- **Tailwind CSS** - Utility-first CSS framework
- **shadcn/ui** - High-quality UI components
- **Lucide React** - Beautiful icon library

## Features

- 🎨 Modern, responsive design
- 🚀 Fast performance with Vite
- 📱 Mobile-first approach
- ♿ Accessible form components
- 🎯 Smooth scrolling navigation
- 📝 Interactive pilot request form with validation
- 🎭 Custom fonts (Gilda Display, Nunito Sans)

## Project Structure

```
kwiktrap-react/
├── src/
│   ├── components/
│   │   ├── ui/               # shadcn/ui components
│   │   │   ├── button.jsx
│   │   │   ├── input.jsx
│   │   │   ├── textarea.jsx
│   │   │   └── label.jsx
│   │   ├── Hero.jsx          # Hero section
│   │   ├── ValueProposition.jsx  # Value prop section
│   │   ├── HowItWorks.jsx    # How it works section
│   │   ├── Proof.jsx         # Proof/benefits section
│   │   └── PilotForm.jsx     # Pilot request form
│   ├── lib/
│   │   └── utils.js          # Utility functions
│   ├── App.jsx               # Main app component
│   ├── main.jsx              # App entry point
│   └── index.css             # Global styles & Tailwind imports
├── public/
│   └── images/               # Product images
├── tailwind.config.js        # Tailwind configuration
└── package.json

```

## Getting Started

### Prerequisites

- Node.js 18+ and npm

### Installation

1. Install dependencies:
```bash
npm install
```

2. Add product images to `public/images/`:
   - `kwiktrap-hero.jpg` - Hero section image
   - `diagram-front.png` - Front view diagram
   - `diagram-side.png` - Side view diagram

### Development

Start the development server:

```bash
npm run dev
```

The app will be available at `http://localhost:5173`

### Build

Create a production build:

```bash
npm run build
```

The build output will be in the `dist/` directory.

### Preview

Preview the production build:

```bash
npm run preview
```

## Components

### Hero
Landing section with headline, description, and CTAs.

### ValueProposition
Four-column grid showcasing product benefits (Simple, Durable, Efficient, Crew-friendly).

### HowItWorks
Step-by-step explanation with numbered list and product diagrams.

### Proof
Municipal retrofit benefits with bullet points and CTAs.

### PilotForm
Interactive form with shadcn/ui components for pilot program requests.

## Customization

### Colors

The primary color scheme uses blue-600. To change this, update the color classes in:
- `src/components/ui/button.jsx`
- `src/components/ui/input.jsx`
- `src/components/ui/textarea.jsx`
- Component files

### Fonts

Fonts are loaded via Google Fonts in `src/index.css`:
- **Gilda Display** - Headings (serif)
- **Nunito Sans** - Body text (sans-serif)

### Form Submission

The pilot form currently logs to console. To connect to a backend:

1. Update `handleSubmit` in `src/components/PilotForm.jsx`
2. Replace the mock API call with your endpoint
3. Add error handling as needed

## Original Source

This is a remake of the WordPress-based Kwiktrap landing page originally located at:
- `/wp-content/themes/ona/page-kwiktrap.php`

## License

Private project - All rights reserved.

## Author

Kwiktrap Inc.
Surrey, BC, Canada
