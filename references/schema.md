# Draft database schema (edit to match your ERD)
author(id PK, name, email)
category(id PK, name)
review(id PK, title, body, rating, review_date, image, author_id FK -> author.id, category_id FK -> category.id)

Join example (lists reviews with author + category):
SELECT review.id, title, rating, author.name, category.name AS category
FROM review
INNER JOIN author ON review.author_id = author.id
INNER JOIN category ON review.category_id = category.id;
