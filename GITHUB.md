# 🚀 A Beginner's Guide to GitHub in VS Code


## 🛠️ One-Time Setup: Set Your Name & Email

Before you make your first "Save Point" (Commit), you need to tell VS Code who you are.

1. Open the **Terminal** in VS Code (Press `Ctrl + ` ` or go to **Terminal > New Terminal**).
2. Copy and paste these two lines (one by one), replacing the text inside the quotes with your own details:

```bash
git config --global user.name "Your Name"

```

```bash
git config --global user.email "your-email@example.com"

```

> **Note:** Use the **same email** you used to sign up for your GitHub account! This ensures you get credit for your work on the GitHub contribution graph.

---

### How to check if it worked?

If they want to double-check, they can type this in the terminal:

```bash
git config --list

```

It will show a list of settings—just look for `user.name` and `user.email` in the list.

---

## 1. The Key Terms

* **Repository (Repo):** Your project folder.
* **Commit:** A "Save Point" with a note saying what you changed.
* **Push:** Uploading your local "Save Points" to the internet (GitHub).
* **Pull:** Downloading the latest version of the code from your teammates.
* **Branch:** A parallel version of the project (so you don't break the main site).

---

## 2. Your Daily Workflow (The "Big Three")

In VS Code, click the **Source Control icon** (it looks like a little branch/node ) on the left sidebar.[which is the third icon]

### Step A: Branching (Work in a Sandbox)

Before you start coding a new feature:

1. Click the **Branch Name** at the very bottom-left of VS Code (usually says `main`).
2. Select **"Create new branch..."**.
3. Name it something simple like `feature-login` or `fix-header`.

### Step B: Committing (Saving your work)

After you write some code:

1. Go to the **Source Control** tab.
2. You will see your changed files under **"Changes"**.
3. Click the **+** icon next to the files to "Stage" them.
4. Type a message in the box (e.g., "Added a new button") and click **Commit**.

### Step C: Pushing (Sharing with the team)

Your "Save Point" is only on your computer until you Push it.

1. Click the **"Publish Branch"** or **"Sync Changes"** button in the Source Control sidebar.
2. Now your code is on GitHub!

---

## 3. How to get your teammate's code

If your friend updated the project and you want their changes:

1. Click the **three dots (...)** at the top of the Source Control menu.
2. Select **Pull**.
3. VS Code will automatically merge their work into yours.

---

## 4. The Golden Rules 🏆

1. **Commit Often:** Small saves are better than one giant save at the end of the day.
2. **Pull First:** Always "Pull" before you start working to make sure you have the latest version.
3. **Don't Touch `main`:** Do your work in a branch, then ask your team to review it before merging it into the `main` branch.

