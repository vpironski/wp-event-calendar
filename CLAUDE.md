# CLAUDE.md — Project Principles

## Code Quality

- Write clean, readable code — clarity over cleverness
- Keep functions small and focused on a single responsibility
- Avoid duplication; reuse existing utilities and WordPress built-ins before writing new code
- Delete unused code rather than commenting it out

## Comments

- Only comment when the logic is not self-evident
- Never restate what the code already says
- Prefer naming variables and functions clearly over explaining them with comments

```php
// Bad
$d = strtotime($event_date); // convert date to timestamp

// Good
$event_timestamp = strtotime($event_date);
```

## WordPress Conventions

- Follow WordPress coding standards (snake_case functions, tabs for indentation)
- Use WordPress APIs and hooks instead of raw SQL or direct PHP where possible
- Prefix custom functions, actions, and filters to avoid collisions (e.g., `cal_`)
- Sanitize inputs, escape outputs — always

## File Structure

```
calendar-app/
├── CLAUDE.md
├── .claude/
└── wordpress/        ← WordPress installation lives here
    ├── wp-config.php
    └── wp-content/
        ├── themes/
        └── plugins/
```

## General

- Do not add features beyond what is asked
- Do not add error handling for impossible scenarios
- Prefer simple solutions; avoid premature abstraction
