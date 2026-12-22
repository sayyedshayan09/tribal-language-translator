# 🌍 Tribal Language Translator

A web app that translates between **English and Indian tribal languages** like Ahirani, Gondi, Banjari, Katkari and Kokna, with **voice input** and **audio output**.

> Diploma final year project (Artificial Intelligence & Machine Learning), Alamuri Ratnmala Institute of Engineering and Technology (ARMIET)

**Live demo:** https://sayyedshayan09.github.io/tribal-language-translator/

![Translation output](ui-translation-output.jpg)

---

## 💡 Why this project?

Many tribal languages in India are spoken mostly orally and are slowly disappearing. Tribal communities face language barriers in schools, hospitals and government offices. This project aims to:

- Bridge the communication gap between tribal and non-tribal people
- Preserve tribal languages digitally (words, phrases, expressions)
- Help tribal students learn in their mother tongue
- Make healthcare, education and government services easier to access

## ✨ Features

- 📝 **Text translation** between English and 15 tribal languages
- 🎤 **Voice input** (speech-to-text) using the browser's Speech Recognition
- 🔊 **Listen** to the translated text (text-to-speech)
- ⇄ **Swap** the source and target languages in one tap
- 🗄️ **Language database** of words and phrases (MySQL or a local JavaScript dictionary)

**Supported languages:** English, Ahirani, Andh, Banjari, Bhunjia, Bhilodi, Chodri, Dangi, Dehwali, Dhanka, Gamit, Gondi, Gowli, Halbi, Katkari, Kokna

## 🛠️ Tech Stack

| Part | Technology |
|---|---|
| Frontend | HTML, CSS, JavaScript |
| Backend | PHP |
| Database | MySQL (XAMPP / WAMP) |
| Voice | Web Speech API (Speech Recognition + Speech Synthesis) |

## 🏗️ System Architecture

![System architecture](system-architecture.jpg)

1. The user **types or speaks** a sentence
2. Voice input is converted to text
3. The **translation system** searches the language database for the matching phrase
4. The result is shown as **text** and can be played as **audio**

### Class Diagram
![Class diagram](class-diagram.jpg)

### Data Flow Diagram
![Data flow diagram](data-flow-diagram.jpg)

## 📸 Screenshots

| Home | Translation (English → Gondi) |
|---|---|
| ![Home](ui-home.jpg) | ![Output](ui-translation-output.jpg) |

## 🚀 How to Run

**Option 1: Quick (no server)**
Open `index.html` in Google Chrome. It uses `dictionary.js` for translations.

**Option 2: With PHP + MySQL (as in the project report)**
1. Install XAMPP and start **Apache** and **MySQL**
2. Copy the project folder into `C:\xampp\htdocs\`
3. Open phpMyAdmin and import `database.sql`
4. In `index.html`, set `USE_PHP_BACKEND = true`
5. Open `http://localhost/tribal-language-translator/`

## 📁 Files

| File | Purpose |
|---|---|
| `index.html` | User interface and frontend logic |
| `dictionary.js` | Local phrase dictionary |
| `translate.php` | Backend that searches the database |
| `database.sql` | MySQL table and sample data |
| `project-report.pdf` | Full project report (black book) |

## ✅ Test Cases

| # | Test | Result |
|---|---|---|
| 1 | Text translation | Pass |
| 2 | Voice input | Pass |
| 3 | Language swap | Pass |
| 4 | Invalid (empty) input | Pass |
| 5 | Audio output | Pass |

## 🔮 Future Scope

- Larger dataset collected with native speakers and linguists
- AI/ML translation models (NLP, Neural Machine Translation) for full sentences
- Android app and offline support
- Speech recognition trained on tribal languages

## 📝 Note

The original source files were lost, so this code was **rebuilt from the project report** (UI design, frontend code, architecture and test cases). The dictionary currently has sample phrases only, and more verified translations can be added in `dictionary.js` or `database.sql`.

## 👤 Author

**Shayan Sayyed**, B.Tech student in AI & Data Science
📧 sayyedshayan09@gmail.com · GitHub: [@sayyedshayan09](https://github.com/sayyedshayan09)
