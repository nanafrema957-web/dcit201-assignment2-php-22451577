# Question 1: Encapsulation – Student Academic Record

**Name:** Nana Abena Frema Agyemang  
**Student ID:** 22451577  
**Course:** DCIT 201  
**Question:** 1 – Encapsulation

## 1. Description

This program demonstrates encapsulation in PHP using a `StudentRecord` class. The class manages a student's academic record by storing their student ID, name and course scores while protecting the data from unauthorized modification.

## 2. Implementation

The `StudentRecord` class includes the following properties and methods:

### Properties

- `$studentId`: A public readonly string that stores the student's ID. It cannot be changed after the object has been created.
- `$name`: A private string that stores the student's name. It can only be accessed and modified through the appropriate methods.
- `$scores`: A private array that stores course codes and their corresponding scores.

### Methods

- `__construct()`: Initializes the student ID and name and validates that the student ID contains exactly 8 digits.
- `setName()`: Removes unnecessary whitespace and rejects an empty name.
- `getName()`: Returns the student's name.
- `addScore()`: Adds a course score after checking the course code format, score range and duplicate courses.
- `getScore()`: Returns the score for a particular course.
- `getCourseCount()`: Returns the total number of courses added.
- `getAverage()`: Calculates the average score and rounds it to 2 decimal places.
- `getGrade()`: Determines the student's grade using a match expression and the specified grading scale.

## 3. Difference Between Private and Readonly

**Private**

The `private` access modifier prevents a property from being accessed directly outside the class. It can only be accessed or modified by methods within the class.

**Readonly**

The `readonly` modifier allows a property to be initialized once but prevents it from being modified after initialization.

## 4. Why Student ID Is Public and Readonly While Scores Are Private

The `$studentId` property is public so that other parts of the program can access the student's ID directly. It is readonly because the ID must remain unchanged after the student record has been created.

The `$scores` property is private because scores should not be accessed or modified directly from outside the class. Keeping it private ensures that all scores are added through the `addScore()` method, where validation checks are performed.

This prevents invalid scores, incorrectly formatted course codes and duplicate courses from being stored.

## 5. Testing

The `index.php` file tests the functionality of the `StudentRecord` class, including:

1. Creating a student record.
2. Displaying and updating the student's name.
3. Adding valid course scores.
4. Rejecting scores above 100.
5. Rejecting duplicate courses.
6. Rejecting incorrectly formatted course codes.
7. Calculating the average score.
8. Retrieving course scores and grades.
9. Returning "N/A" for courses that have not been added.
10. Rejecting an empty student name.
11. Preventing direct access to the private `$scores` property.
12. Preventing modification of the readonly `$studentId` property.

## 6. Conclusion

This program demonstrates encapsulation by protecting student academic information and ensuring that data is accessed and modified through controlled methods. It also demonstrates the use of constructor property promotion, validation, private properties, readonly properties and match expressions in PHP.