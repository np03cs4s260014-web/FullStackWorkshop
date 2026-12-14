-- TASK 1: IDENTIFY PROJECT DATA

SELECT * FROM courses;
SELECT * FROM learning_resources;
SELECT * FROM links;
SELECT * FROM media;
SELECT * FROM study_tips;

-- TASK 2: DATABASE NORMALIZATION

-- 1NF: Each column contains a single atomic value.
-- 2NF: Every non-key attribute depends on the whole key.
-- 3NF: No transitive dependencies exist.

-- TASK 3: CREATE TABLE RELATIONSHIP

-- Add course_id column to learning_resources.

ALTER TABLE learning_resources
ADD course_id INT NULL;


-- Assign course IDs to existing resources.

UPDATE learning_resources
SET course_id = 1
WHERE id = 1;

UPDATE learning_resources
SET course_id = 2
WHERE id = 2;


-- Add foreign key constraint.

ALTER TABLE learning_resources
ADD CONSTRAINT fk_learning_resources_courses
FOREIGN KEY (course_id)
REFERENCES courses(id);


-- Check the table.

SELECT * FROM learning_resources;

-- TASK 4: INSERT SAMPLE DATA

INSERT INTO learning_resources
(title, description, category, resource_url, course_id)
VALUES
(
    'CSS Fundamentals',
    'Learn CSS styling and layouts.',
    'Web Development',
    'https://www.w3schools.com/css/',
    1
),
(
    'JavaScript Basics',
    'Introduction to JavaScript programming.',
    'Programming',
    'https://www.w3schools.com/js/',
    2
);


-- Display all learning resources.

SELECT * FROM learning_resources;


-- TASK 5: INNER JOIN

SELECT
    courses.title AS Course_Name,
    learning_resources.title AS Resource_Name,
    learning_resources.category
FROM courses
INNER JOIN learning_resources
ON courses.id = learning_resources.course_id;


-- =====================================================
-- TASK 5: LEFT JOIN
-- =====================================================

SELECT
    courses.title AS Course_Name,
    learning_resources.title AS Resource_Name
FROM courses
LEFT JOIN learning_resources
ON courses.id = learning_resources.course_id;


-- TASK 6: CREATE A VIEW

CREATE VIEW course_resources AS
SELECT
    courses.title AS Course_Name,
    learning_resources.title AS Resource_Name,
    learning_resources.category,
    learning_resources.resource_url
FROM courses
INNER JOIN learning_resources
ON courses.id = learning_resources.course_id;


-- Test the VIEW.

SELECT * FROM course_resources;

-- TASK 7: AGGREGATION AND GROUP BY

SELECT
    courses.title AS Course_Name,
    COUNT(learning_resources.id) AS Total_Resources
FROM courses
LEFT JOIN learning_resources
ON courses.id = learning_resources.course_id
GROUP BY courses.id, courses.title;

-- TASK 8: COMMON TABLE EXPRESSION (CTE)

WITH ResourceCounts AS (
    SELECT
        course_id,
        COUNT(*) AS Total_Resources
    FROM learning_resources
    GROUP BY course_id
)

SELECT
    courses.title AS Course_Name,
    COALESCE(ResourceCounts.Total_Resources, 0)
    AS Total_Resources
FROM courses
LEFT JOIN ResourceCounts
ON courses.id = ResourceCounts.course_id;