# DCIT 201 Assignment 2
Samuel Amartey-Amarh 22472783
REMEMBER REPOSITORY LINK
## Question 1: Encapsulation
Run: `cd q1-encapsulation` then `php index.php`

### Output
```text
STUDENT ACADEMIC RECORD
-----------------------
Student ID: 12345678
Student Name: Samuel

ADDING SCORES
bool(true)
bool(true)
bool(true)

TESTING INVALID SCORES
bool(false)
bool(false)
bool(false)

AVERAGE: 73.67
COURSE COUNT: 3

GRADES
DCIT 201: A
DCIT 203: B
DCIT 205: C
DCIT 209: N/A

TESTING EMPTY NAME
Error: Name cannot be empty.

TESTING PRIVATE SCORES
Cannot access private scores.

TESTING READONLY STUDENT ID
Cannot change readonly student ID.
```

### Answer
A private property can only be accessed directly inside its class, while a readonly property cannot be changed after initialization.

The studentId is public readonly so it can be viewed but not changed. The scores property is private to prevent direct access and ensure scores are added through the addScore() method.

## Question 2: Inheritance
Run: `cd q2-inheritance` then `php index.php`

### Output

### Answer

## Question 3: Polymorphism
Run: `cd q3-polymorphism` then `php index.php`

### Output

### Answer

## Question 4: Abstraction
Run: `cd q4-abstraction` then `php index.php`

### Output

### Answer

## AI use
I used claude to understand the assignment requirements, learn PHP concepts and troubleshoot errors.