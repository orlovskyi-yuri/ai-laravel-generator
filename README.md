# AI Content Generation Tool (Laravel 12 + Groq API)

A simple demonstration project showing how to integrate Groq API directly into a Laravel 12 application.  
The goal is to provide an easy way to generate high-quality product descriptions using AI — completely free for development purposes.

---

## 🚀 Features

- Simple UI to enter a product name
- AI-generated product description using Groq API
- Clean service-based architecture (GroqService)
- Ready-to-use controller, routes, views
- API endpoint for programmatic integration
- Laravel 12 project structure

---

## 🧰 Tech Stack

- **PHP 8.3+**
- **Laravel 12**
- **Groq API**
- **TailwindCSS** (for basic styling)

---

## 📦 Installation

Clone the repository:

```
git clone https://github.com/yourname/ai-laravel-generator.git
cd ai-laravel-generator
```

Install dependencies:

```
composer install
```

Copy environment file:

```
cp .env.example .env
php artisan key:generate
```

Add your **Groq API key** in `.env`:

```
GROQ_API_KEY=your_api_key_here
GROQ_MODEL=llama3-8b-8192
```

Run the development server:

```
php artisan serve
```

Visit:

```
http://127.0.0.1:8000
```

---

## 🧠 How It Works

The project contains a dedicated service:

### **`app/Services/GroqService.php`**

This class handles the communication with Groq API using HTTP requests:

```php
$response = Http::withToken($this->apiKey)
    ->post('https://api.groq.com/openai/v1/chat/completions', [
        'model' => $this->model,
        'messages' => [
            ['role' => 'user', 'content' => $prompt]
        ]
    ]);
```

The controller then returns the result to a simple Blade view.

---

## 📡 API Endpoint

A dedicated API route is included:

### **POST /api/generate-description**

Body:

```json
{
  "title": "Red T-Shirt"
}
```

Response:

```json
{
  "description": "A beautifully crafted bright-red T-shirt..."
}
```

---

## 🖼 UI Pages

- `/` — product input form
- `/generate` — generated description page

Located in:

```
resources/views/
```

---

## 🗂 Project Structure

```
app/
  Services/
    GroqService.php
  Http/Controllers/
    AiController.php
routes/
  web.php
  api.php
resources/views/
  form.blade.php
  result.blade.php
```

---

## 🤝 Contributing

Feel free to submit pull requests or open issues if you’d like to extend this project.  
Ideas: Dockerfile, Swagger docs, Vue front-end, job queueing for bulk generation, etc.

---

## 📄 License

MIT

---

## ⭐ About This Project

This project demonstrates how to embed AI capabilities directly into a Laravel backend application using **Groq API**, enabling custom, flexible, and free AI-powered tools for real business use-cases.
