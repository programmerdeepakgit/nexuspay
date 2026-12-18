# Publish NEXUS PAY on GitHub

Replace `YOUR_GITHUB_REPOSITORY_URL` with the HTTPS URL of the empty repository you create under your GitHub account. Example format: `https://github.com/programmerdeepakgit/nexus-pay.git` (use the exact repository name you create).

```bash
git init
git branch -M main
git add .
git status
git commit -m "chore: prepare NEXUS PAY open-source release"
git remote add origin YOUR_GITHUB_REPOSITORY_URL
git push -u origin main
```

For an existing repository:

```bash
git status
git add .
git commit -m "feat: prepare NEXUS PAY open-source release"
git push origin main
```

Before pushing, confirm `htdocs/config.local.php`, customer uploads, logs, SQL dumps, and credentials are not staged. Check with `git status --short` and inspect staged files with `git diff --cached --stat`.

## Create a version tag

```bash
git tag -a v2.0.1 -m "NEXUS PAY 2.0.1 open-source release"
git push origin v2.0.1
```

## Invite contributions

Enable Issues and Pull Requests in repository settings. Add repository topics such as `php`, `mysql`, `upi`, `payment-links`, `infinityfree`, and `open-source`. Publish the feature-status matrix so contributors can distinguish implemented functionality from roadmap work.
