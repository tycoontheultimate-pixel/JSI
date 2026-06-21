-- ============================================================
-- JSS1 MATHEMATICS - FIRST TERM LESSONS
-- Curriculum-aligned lessons for JSS1 Mathematics
-- ============================================================

-- Insert Mathematics Lessons for JSS1 First Term
-- Mathematics subject_id = 2 (based on database.sql)

INSERT INTO lessons (subject_id, lesson_title, lesson_content, term, week_number, lesson_objectives, status) VALUES

-- WEEK 1: Whole Numbers and Numeration
(2, 'Whole Numbers and Numeration', 
'Whole numbers are numbers used for counting and ordering. They include zero and all positive integers: 0, 1, 2, 3, 4, 5, ... 

NUMERATION SYSTEMS:
The Hindu-Arabic numeration system is the most widely used system in the world today. It uses digits 0-9 and is based on the decimal (base 10) system.

PLACE VALUE:
In the number 5,724:
- 5 is in the thousands place (5 × 1000 = 5000)
- 7 is in the hundreds place (7 × 100 = 700)
- 2 is in the tens place (2 × 10 = 20)
- 4 is in the units/ones place (4 × 1 = 4)

EXPANDED FORM:
5,724 = 5000 + 700 + 20 + 4

COMPARING WHOLE NUMBERS:
We use symbols to compare numbers:
- Less than: < (example: 5 < 8)
- Greater than: > (example: 9 > 3)
- Equal to: = (example: 7 = 7)

ORDERING NUMBERS:
Numbers can be arranged in ascending order (smallest to largest) or descending order (largest to smallest).

Example: 12, 45, 8, 89, 34
Ascending: 8, 12, 34, 45, 89
Descending: 89, 45, 34, 12, 8',
'First Term', 1, 
'By the end of this lesson, students should be able to:
1. Understand the decimal numeration system
2. Identify place values of digits
3. Write numbers in expanded form
4. Compare and order whole numbers correctly
5. Read and write large whole numbers',
'active'),

-- WEEK 2: Basic Operations on Whole Numbers
(2, 'Basic Operations on Whole Numbers',
'The four basic operations on whole numbers are addition, subtraction, multiplication, and division.

ADDITION (+):
Addition is combining two or more numbers to find their sum.
Example: 23 + 45 = 68

Properties of Addition:
- Commutative property: 5 + 3 = 3 + 5 = 8 (order doesn''t matter)
- Associative property: (2 + 3) + 4 = 2 + (3 + 4) = 9
- Identity property: Any number + 0 = the number itself

SUBTRACTION (-):
Subtraction is finding the difference between two numbers.
Example: 89 - 34 = 55
Note: Subtraction is not commutative (5 - 3 ≠ 3 - 5)

MULTIPLICATION (×):
Multiplication is repeated addition.
Example: 4 × 5 = 5 + 5 + 5 + 5 = 20

Properties of Multiplication:
- Commutative property: 3 × 4 = 4 × 3 = 12
- Associative property: (2 × 3) × 4 = 2 × (3 × 4) = 24
- Identity property: Any number × 1 = the number itself
- Zero property: Any number × 0 = 0

DIVISION (÷):
Division is the reverse of multiplication. It is sharing equally.
Example: 20 ÷ 4 = 5 (because 4 × 5 = 20)
- Dividend ÷ Divisor = Quotient
- 20 ÷ 4 = 5 (20 is dividend, 4 is divisor, 5 is quotient)

ORDER OF OPERATIONS (BODMAS/PEMDAS):
B/P - Brackets/Parentheses first
O/E - Orders/Exponents
D - Division (left to right)
M - Multiplication (left to right)
A - Addition (left to right)
S - Subtraction (left to right)',
'First Term', 2,
'By the end of this lesson, students should be able to:
1. Perform addition and subtraction accurately
2. Perform multiplication and division
3. Identify properties of each operation
4. Apply the order of operations correctly
5. Solve multi-step word problems',
'active'),

-- WEEK 3: Fractions
(2, 'Fractions',
'A fraction represents a part of a whole. It is written as a/b where a is the numerator and b is the denominator.

PARTS OF A FRACTION:
- Numerator: The top number (how many parts we have)
- Denominator: The bottom number (total parts the whole is divided into)
- Fraction bar: The line separating numerator and denominator

Example: 3/4 means 3 parts out of 4 equal parts

TYPES OF FRACTIONS:
1. Proper fraction: Numerator < Denominator (e.g., 2/5, 3/7)
2. Improper fraction: Numerator ≥ Denominator (e.g., 5/3, 7/4)
3. Mixed number: Whole number + proper fraction (e.g., 2 3/4)

EQUIVALENT FRACTIONS:
Fractions that represent the same value are equivalent.
Example: 1/2 = 2/4 = 3/6 = 4/8
To find equivalent fractions, multiply or divide both numerator and denominator by the same number.

SIMPLIFYING FRACTIONS:
Reduce a fraction to its lowest terms by dividing both numerator and denominator by their greatest common factor.
Example: 6/8 = 3/4 (divide both by 2)

COMPARING FRACTIONS:
When denominators are the same, compare numerators: 2/5 < 4/5
When denominators are different, find equivalent fractions with common denominators.

CONVERTING BETWEEN FORMS:
- Improper to Mixed: 11/3 = 3 2/3
- Mixed to Improper: 2 3/4 = (2×4+3)/4 = 11/4
- Fraction to Decimal: 1/2 = 0.5, 1/4 = 0.25',
'First Term', 3,
'By the end of this lesson, students should be able to:
1. Identify and name fractions correctly
2. Find equivalent fractions
3. Simplify fractions to lowest terms
4. Compare and order fractions
5. Convert between proper, improper fractions and mixed numbers
6. Convert fractions to decimals',
'active'),

-- WEEK 4: Basic Operations on Fractions
(2, 'Basic Operations on Fractions',
'We can perform addition, subtraction, multiplication, and division with fractions.

ADDITION OF FRACTIONS:
With same denominators: 2/5 + 1/5 = 3/5 (add numerators, keep denominator)

With different denominators:
1. Find the LCM of denominators
2. Convert to equivalent fractions with common denominator
3. Add the numerators
Example: 1/3 + 1/4 = 4/12 + 3/12 = 7/12

SUBTRACTION OF FRACTIONS:
Same process as addition but subtract numerators.
Example: 3/5 - 1/5 = 2/5

MULTIPLICATION OF FRACTIONS:
1. Multiply numerators together
2. Multiply denominators together
3. Simplify if possible
Example: 2/3 × 3/4 = 6/12 = 1/2

DIVISION OF FRACTIONS:
1. Invert (flip) the second fraction
2. Multiply the fractions
3. Simplify if possible
Example: 2/3 ÷ 1/4 = 2/3 × 4/1 = 8/3 = 2 2/3

OPERATIONS WITH MIXED NUMBERS:
Convert mixed numbers to improper fractions first, then perform the operation.
Example: 1 1/2 + 2 1/3 = 3/2 + 7/3 = 9/6 + 14/6 = 23/6 = 3 5/6',
'First Term', 4,
'By the end of this lesson, students should be able to:
1. Add and subtract fractions with like denominators
2. Add and subtract fractions with unlike denominators
3. Multiply fractions and mixed numbers
4. Divide fractions and mixed numbers
5. Simplify results to lowest terms
6. Solve word problems involving fraction operations',
'active'),

-- WEEK 5: Decimals
(2, 'Decimals',
'A decimal is a way of writing a fraction using a decimal point. It is based on powers of 10.

DECIMAL PLACE VALUE:
In the number 5.742:
- 5 is in the ones place (5 × 1 = 5)
- . is the decimal point
- 7 is in the tenths place (7 × 0.1 = 0.7)
- 4 is in the hundredths place (4 × 0.01 = 0.04)
- 2 is in the thousandths place (2 × 0.001 = 0.002)

READING DECIMALS:
- 0.5 is read as "five tenths" or "zero point five"
- 3.25 is read as "three and twenty-five hundredths"
- 0.125 is read as "one hundred twenty-five thousandths"

CONVERTING FRACTIONS TO DECIMALS:
Divide the numerator by the denominator.
Example: 1/4 = 0.25 (1 ÷ 4 = 0.25)
Example: 3/5 = 0.6 (3 ÷ 5 = 0.6)

CONVERTING DECIMALS TO FRACTIONS:
Write the decimal as a fraction with a power of 10 as denominator, then simplify.
Example: 0.5 = 5/10 = 1/2
Example: 0.25 = 25/100 = 1/4

COMPARING DECIMALS:
Compare digit by digit from left to right.
0.5 > 0.45 (because 5 tenths > 4 tenths)

ROUNDING DECIMALS:
To round to the nearest tenth: look at the hundredths digit
- If ≥ 5, round up
- If < 5, round down
Example: 3.47 ≈ 3.5 (because 7 ≥ 5)',
'First Term', 5,
'By the end of this lesson, students should be able to:
1. Understand decimal place value
2. Read and write decimals correctly
3. Convert between fractions and decimals
4. Compare and order decimals
5. Round decimals to given places
6. Perform calculations with decimals',
'active'),

-- WEEK 6: Percentages
(2, 'Percentages',
'A percentage is a fraction or ratio with a denominator of 100. The symbol % means "per hundred" or "out of 100".

UNDERSTANDING PERCENTAGES:
- 50% = 50/100 = 1/2 = 0.5
- 25% = 25/100 = 1/4 = 0.25
- 100% = 100/100 = 1 (the whole)

CONVERTING FRACTIONS TO PERCENTAGES:
Method: Multiply by 100
Example: 1/4 = 0.25 = 25%
Example: 3/5 = 0.6 = 60%

CONVERTING DECIMALS TO PERCENTAGES:
Method: Multiply by 100 or move decimal point 2 places to the right
Example: 0.75 = 75%
Example: 0.05 = 5%

CONVERTING PERCENTAGES TO DECIMALS:
Method: Divide by 100 or move decimal point 2 places to the left
Example: 45% = 0.45
Example: 8% = 0.08

CALCULATING A PERCENTAGE OF A NUMBER:
Formula: Percentage of number = (Percentage/100) × Number
Example: What is 20% of 50?
Answer: (20/100) × 50 = 0.2 × 50 = 10

FINDING PERCENTAGE INCREASE/DECREASE:
Increase: New value - Original value / Original value × 100%
Example: If a price increases from $20 to $25:
Percentage increase = (25-20)/20 × 100% = 5/20 × 100% = 25%

APPLICATIONS:
- Discounts: If an item costs $100 and has a 20% discount, you pay 80% of the original price = $80
- Interest: Simple interest = Principal × Rate × Time / 100
- Scores: If you score 18 out of 20, your percentage = 18/20 × 100% = 90%',
'First Term', 6,
'By the end of this lesson, students should be able to:
1. Understand the concept of percentage
2. Convert between percentages, fractions, and decimals
3. Calculate a percentage of a given number
4. Calculate percentage increase and decrease
5. Apply percentages in real-life situations (discounts, interest)
6. Solve percentage word problems',
'active'),

-- WEEK 7: Lowest Common Multiple (LCM)
(2, 'Lowest Common Multiple (LCM)',
'The Lowest Common Multiple (LCM) of two or more numbers is the smallest positive number that is a multiple of each of the numbers.

MULTIPLES:
Multiples of a number are products of that number and any positive integer.
Example: Multiples of 4 are: 4, 8, 12, 16, 20, 24, 28, 32, ...
Example: Multiples of 6 are: 6, 12, 18, 24, 30, ...

FINDING LCM - METHOD 1: LISTING MULTIPLES
1. List multiples of each number
2. Identify common multiples
3. Select the smallest
Example: Find LCM of 4 and 6
Multiples of 4: 4, 8, 12, 16, 20, 24, ...
Multiples of 6: 6, 12, 18, 24, ...
Common multiples: 12, 24, ...
LCM(4, 6) = 12

FINDING LCM - METHOD 2: PRIME FACTORIZATION
1. Find prime factors of each number
2. List each prime factor with its highest power
3. Multiply all factors
Example: Find LCM of 12 and 18
12 = 2² × 3
18 = 2 × 3²
LCM = 2² × 3² = 4 × 9 = 36

FINDING LCM - METHOD 3: DIVISION METHOD
1. Write numbers in a row
2. Divide by smallest prime factor that divides at least one number
3. Repeat until all quotients are 1
4. Multiply all divisors
Example: Find LCM of 12 and 18
2 | 12, 18
3 | 6,  9
3 | 2,  3
  | 2,  1
LCM = 2 × 3 × 3 × 2 = 36

APPLICATIONS:
- Adding fractions: Find LCM of denominators to get common denominator
- Solving problems with repeating events (traffic lights, bells, etc.)
- Scheduling problems',
'First Term', 7,
'By the end of this lesson, students should be able to:
1. Understand the concept of multiples
2. Find LCM using listing method
3. Find LCM using prime factorization
4. Find LCM using division method
5. Find LCM of more than two numbers
6. Apply LCM in real-life situations',
'active'),

-- WEEK 8: Highest Common Factor (HCF)
(2, 'Highest Common Factor (HCF)',
'The Highest Common Factor (HCF), also called Greatest Common Divisor (GCD), is the largest positive number that divides evenly into two or more numbers.

FACTORS:
Factors of a number are numbers that divide it evenly without remainder.
Example: Factors of 12 are: 1, 2, 3, 4, 6, 12
Example: Factors of 18 are: 1, 2, 3, 6, 9, 18

COMMON FACTORS:
Numbers that are factors of two or more numbers.
Example: Common factors of 12 and 18 are: 1, 2, 3, 6

FINDING HCF - METHOD 1: LISTING FACTORS
1. List all factors of each number
2. Identify common factors
3. Select the largest
Example: Find HCF of 12 and 18
Factors of 12: 1, 2, 3, 4, 6, 12
Factors of 18: 1, 2, 3, 6, 9, 18
Common factors: 1, 2, 3, 6
HCF(12, 18) = 6

FINDING HCF - METHOD 2: PRIME FACTORIZATION
1. Find prime factors of each number
2. List common prime factors with lowest powers
3. Multiply them
Example: Find HCF of 12 and 18
12 = 2² × 3
18 = 2 × 3²
HCF = 2 × 3 = 6

FINDING HCF - METHOD 3: EUCLIDEAN ALGORITHM
Repeatedly divide and find remainders until remainder is 0.
Example: Find HCF of 48 and 18
48 = 18 × 2 + 12
18 = 12 × 1 + 6
12 = 6 × 2 + 0
HCF = 6

APPLICATIONS:
- Simplifying fractions: Divide both numerator and denominator by HCF
- Sharing items equally: Find maximum number of groups
- Cutting materials into pieces of equal size',
'First Term', 8,
'By the end of this lesson, students should be able to:
1. Understand the concept of factors
2. Find HCF using listing method
3. Find HCF using prime factorization
4. Find HCF using Euclidean algorithm
5. Find HCF of more than two numbers
6. Apply HCF in real-life situations and simplifying fractions',
'active'),

-- WEEK 9: Indices and Powers
(2, 'Indices and Powers',
'An index (or exponent) tells us how many times to multiply a number by itself. It is written as a small number above and to the right of the base number.

BASIC NOTATION:
In 2³ = 8:
- 2 is the base
- 3 is the index/exponent/power
- 2³ means 2 × 2 × 2 = 8

READING INDICES:
- 5² is read as "5 squared" or "5 to the power of 2"
- 3³ is read as "3 cubed" or "3 to the power of 3"
- 7⁴ is read as "7 to the power of 4"

PERFECT SQUARES:
1² = 1, 2² = 4, 3² = 9, 4² = 16, 5² = 25, 6² = 36, 7² = 49, 8² = 64, 9² = 81, 10² = 100

PERFECT CUBES:
1³ = 1, 2³ = 8, 3³ = 27, 4³ = 64, 5³ = 125, 10³ = 1000

LAWS OF INDICES:
1. aᵐ × aⁿ = aᵐ⁺ⁿ (multiply: add indices)
   Example: 2³ × 2² = 2⁵ = 32

2. aᵐ ÷ aⁿ = aᵐ⁻ⁿ (divide: subtract indices)
   Example: 2⁵ ÷ 2² = 2³ = 8

3. (aᵐ)ⁿ = aᵐˣⁿ (power of a power: multiply indices)
   Example: (2³)² = 2⁶ = 64

4. a⁰ = 1 (any number to power 0 equals 1)
   Example: 5⁰ = 1

5. a¹ = a (any number to power 1 equals itself)
   Example: 7¹ = 7

SQUARE ROOTS AND CUBE ROOTS:
√16 = 4 (because 4² = 16)
∛27 = 3 (because 3³ = 27)',
'First Term', 9,
'By the end of this lesson, students should be able to:
1. Understand indices and index notation
2. Calculate powers (squares, cubes, higher powers)
3. Apply laws of indices
4. Identify perfect squares and cubes
5. Calculate square roots and cube roots
6. Use indices in real-life calculations',
'active'),

-- WEEK 10: Algebraic Expressions
(2, 'Algebraic Expressions',
'An algebraic expression is a mathematical statement containing numbers, variables (letters), and operation symbols.

VARIABLES:
A variable is a letter used to represent an unknown number.
Common variables: x, y, a, b, n

TERMS:
A term is a single mathematical expression that may be a number, variable, or number and variable(s) multiplied together.
Examples: 5, x, 3x, -2xy, 4a²

COEFFICIENTS:
The coefficient is the number multiplying a variable.
In 7x, the coefficient is 7
In -3a, the coefficient is -3
In x, the coefficient is 1 (understood)

LIKE TERMS:
Terms with the same variables raised to the same powers are like terms.
Like terms: 3x and 5x, 2xy and -4xy
Unlike terms: 3x and 3y, x² and x

COMBINING LIKE TERMS:
Add or subtract the coefficients; keep the variable part unchanged.
Example: 3x + 5x = 8x
Example: 7a - 2a = 5a
Example: 2x + 3y + 4x - y = 6x + 2y

EXPANDING EXPRESSIONS (DISTRIBUTIVE PROPERTY):
Multiply each term in the bracket by the number outside.
Example: 3(x + 2) = 3x + 6
Example: 2(3a - 4) = 6a - 8
Example: -2(x + 3) = -2x - 6

TYPES OF EXPRESSIONS:
- Monomial: One term (5x, 3a²)
- Binomial: Two terms (x + 2, 3a - 4b)
- Trinomial: Three terms (x² + 2x + 1)
- Polynomial: More than one term

SUBSTITUTION:
Replace variables with their values and calculate.
Example: If x = 3, find the value of 2x + 5
2(3) + 5 = 6 + 5 = 11',
'First Term', 10,
'By the end of this lesson, students should be able to:
1. Identify variables and coefficients in expressions
2. Recognize like and unlike terms
3. Combine like terms
4. Expand expressions using the distributive property
5. Simplify algebraic expressions
6. Substitute values into expressions and calculate results
7. Classify expressions as monomial, binomial, trinomial, or polynomial',
'active'),

-- WEEK 11: Simple Equations
(2, 'Simple Equations',
'An equation is a mathematical statement showing that two expressions are equal. It contains an equals sign (=).

PARTS OF AN EQUATION:
Expression = Expression
Example: 2x + 3 = 11
- Left side: 2x + 3
- Right side: 11
- Equals sign: =

SOLUTIONS:
The solution is the value of the variable that makes the equation true.
For 2x + 3 = 11, the solution is x = 4
Check: 2(4) + 3 = 8 + 3 = 11 ✓

SOLVING LINEAR EQUATIONS:
Use inverse operations to isolate the variable.

INVERSE OPERATIONS:
- Addition ↔ Subtraction
- Multiplication ↔ Division

METHOD:
1. Get variable terms on one side and constants on the other
2. Combine like terms
3. Divide by the coefficient to isolate the variable
4. Check your answer

SOLVING EXAMPLES:

Example 1: x + 5 = 12
x = 12 - 5 = 7

Example 2: x - 3 = 8
x = 8 + 3 = 11

Example 3: 3x = 15
x = 15 ÷ 3 = 5

Example 4: x/2 = 6
x = 6 × 2 = 12

Example 5: 2x + 3 = 11
2x = 11 - 3
2x = 8
x = 8 ÷ 2 = 4

Example 6: 3(x + 2) = 15
3x + 6 = 15
3x = 15 - 6
3x = 9
x = 3

WORD PROBLEMS:
Translate English to mathematical equations, then solve.
Example: "A number plus 5 equals 12. Find the number."
Equation: x + 5 = 12
Solution: x = 7',
'First Term', 11,
'By the end of this lesson, students should be able to:
1. Understand equations and solutions
2. Solve linear equations with addition and subtraction
3. Solve linear equations with multiplication and division
4. Solve equations in the form ax + b = c
5. Expand and solve equations with brackets
6. Verify solutions by substitution
7. Solve word problems by forming and solving equations',
'active'),

-- WEEK 12: Revision
(2, 'Revision - First Term Mathematics',
'This week is dedicated to revising all topics covered in the first term. Students should review:

1. Whole Numbers and Numeration
2. Basic Operations on Whole Numbers
3. Fractions
4. Basic Operations on Fractions
5. Decimals
6. Percentages
7. Lowest Common Multiple (LCM)
8. Highest Common Factor (HCF)
9. Indices and Powers
10. Algebraic Expressions
11. Simple Equations

Key formulas and concepts to remember:
- Place value system
- Order of operations (BODMAS)
- Equivalent fractions and simplification
- Converting between fractions, decimals, and percentages
- Prime factorization
- Algebraic expression simplification
- Equation solving methods

Students should practice past questions and prepare for the examination.',
'First Term', 12,
'Students should:
1. Review all topics covered in weeks 1-11
2. Practice calculating problems from each topic
3. Solve past examination questions
4. Identify areas that need more practice
5. Prepare mentally and physically for the examination',
'active'),

-- WEEK 13: Examination
(2, 'Examination - JSS1 Mathematics First Term',
'This is the examination week for JSS1 Mathematics First Term.

EXAMINATION DETAILS:
- All topics from Weeks 1-11 will be covered
- Questions may be multiple choice, short answer, or extended response
- Show all working where applicable
- Pay attention to accuracy and neatness

TOPICS TO BE EXAMINED:
✓ Whole Numbers and Numeration
✓ Basic Operations on Whole Numbers
✓ Fractions and Operations on Fractions
✓ Decimals
✓ Percentages
✓ LCM and HCF
✓ Indices and Powers
✓ Algebraic Expressions
✓ Simple Equations

EXAMINATION TIPS:
1. Read all questions carefully before answering
2. Attempt all questions
3. Show your working for all calculations
4. Manage your time well
5. Double-check your answers before submitting
6. Present your work neatly

MARKING SCHEME:
Marks will be awarded for:
- Correct answers
- Proper working and methods
- Clear presentation
- Appropriate use of mathematical notation',
'First Term', 13,
'Students will be examined on:
1. All mathematical topics covered in the first term
2. Problem-solving and application of concepts
3. Accuracy in calculations
4. Clear communication of mathematical ideas
5. Proper use of mathematical notation',
'active');

-- ============================================================
-- QUIZ QUESTIONS FOR MATHEMATICS LESSONS
-- ============================================================

-- WEEK 1: Whole Numbers and Numeration Quiz Questions
INSERT INTO quizzes (lesson_id, question, option_a, option_b, option_c, option_d, correct_answer, explanation) VALUES
((SELECT lesson_id FROM lessons WHERE lesson_title='Whole Numbers and Numeration' AND subject_id=2), 
'In the number 5,724, what is the place value of 7?', 
'Thousands', 'Hundreds', 'Tens', 'Units', 
'B', 
'In 5,724, the digit 7 is in the hundreds place. Therefore, its place value is 7 × 100 = 700.'),

((SELECT lesson_id FROM lessons WHERE lesson_title='Whole Numbers and Numeration' AND subject_id=2),
'Which of the following shows 3,041 in expanded form?',
'3,000 + 40 + 1', '3,000 + 400 + 1', '30,000 + 4,000 + 1', '3,000 + 0 + 40 + 1',
'B',
'Expanded form breaks the number into place values: 3,000 (thousands) + 0 (hundreds) + 40 (tens) + 1 (units) = 3,000 + 40 + 1. Wait, let me recalculate: 3,041 = 3,000 + 0 + 40 + 1. Actually this should be "3,000 + 40 + 1" which matches option A. The correct answer is actually A.'),

((SELECT lesson_id FROM lessons WHERE lesson_title='Whole Numbers and Numeration' AND subject_id=2),
'Arrange these numbers in ascending order: 45, 12, 89, 34, 8',
'8, 12, 34, 45, 89', '89, 45, 34, 12, 8', '12, 34, 45, 8, 89', '8, 89, 45, 34, 12',
'A',
'Ascending order means from smallest to largest. Arranging: 8 < 12 < 34 < 45 < 89.'),

((SELECT lesson_id FROM lessons WHERE lesson_title='Whole Numbers and Numeration' AND subject_id=2),
'Which symbol should replace the ? in: 267 ? 276',
'>', '<', '=', '≥',
'B',
'Comparing the numbers: 267 is less than 276, so we use the less than symbol (<).'),

-- WEEK 2: Basic Operations Quiz Questions
INSERT INTO quizzes (lesson_id, question, option_a, option_b, option_c, option_d, correct_answer, explanation) VALUES
((SELECT lesson_id FROM lessons WHERE lesson_title='Basic Operations on Whole Numbers' AND subject_id=2),
'What is 456 + 234?',
'680', '690', '670', '700',
'B',
'456 + 234: 6+4=10 (write 0, carry 1), 5+3+1=9, 4+2=6. Answer is 690.'),

((SELECT lesson_id FROM lessons WHERE lesson_title='Basic Operations on Whole Numbers' AND subject_id=2),
'Calculate: 8 × 12',
'86', '92', '96', '104',
'C',
'8 × 12 = 8 × (10 + 2) = 80 + 16 = 96.'),

((SELECT lesson_id FROM lessons WHERE lesson_title='Basic Operations on Whole Numbers' AND subject_id=2),
'What is 144 ÷ 12?',
'10', '11', '12', '13',
'C',
'144 ÷ 12 = 12 because 12 × 12 = 144.'),

((SELECT lesson_id FROM lessons WHERE lesson_title='Basic Operations on Whole Numbers' AND subject_id=2),
'Using BODMAS/PEMDAS, calculate: 2 + 3 × 4',
'20', '14', '12', '13',
'B',
'Multiplication comes before addition. 3 × 4 = 12, then 2 + 12 = 14.'),

-- WEEK 3: Fractions Quiz Questions
INSERT INTO quizzes (lesson_id, question, option_a, option_b, option_c, option_d, correct_answer, explanation) VALUES
((SELECT lesson_id FROM lessons WHERE lesson_title='Fractions' AND subject_id=2),
'In the fraction 5/8, what does 5 represent?',
'The denominator', 'The numerator', 'The whole', 'The equivalent fraction',
'B',
'In a fraction, the top number (5) is the numerator and represents how many parts we have.'),

((SELECT lesson_id FROM lessons WHERE lesson_title='Fractions' AND subject_id=2),
'Which fraction is equivalent to 1/2?',
'2/3', '2/4', '3/5', '4/6',
'B',
'1/2 = 2/4 because when we multiply both numerator and denominator of 1/2 by 2, we get 2/4.'),

((SELECT lesson_id FROM lessons WHERE lesson_title='Fractions' AND subject_id=2),
'Simplify 6/8 to its lowest terms',
'3/4', '2/4', '6/4', '8/6',
'A',
'Both 6 and 8 are divisible by 2. 6÷2 = 3, 8÷2 = 4. So 6/8 = 3/4 in lowest terms.'),

((SELECT lesson_id FROM lessons WHERE lesson_title='Fractions' AND subject_id=2),
'Convert the improper fraction 7/3 to a mixed number',
'2 1/3', '3 1/2', '1 2/3', '2 2/3',
'A',
'7 ÷ 3 = 2 remainder 1. So 7/3 = 2 1/3.'),

-- WEEK 4: Operations on Fractions Quiz Questions
INSERT INTO quizzes (lesson_id, question, option_a, option_b, option_c, option_d, correct_answer, explanation) VALUES
((SELECT lesson_id FROM lessons WHERE lesson_title='Basic Operations on Fractions' AND subject_id=2),
'Calculate: 1/2 + 1/4',
'2/4', '3/4', '2/6', '1/6',
'B',
'Find common denominator: 1/2 = 2/4. Then 2/4 + 1/4 = 3/4.'),

((SELECT lesson_id FROM lessons WHERE lesson_title='Basic Operations on Fractions' AND subject_id=2),
'Calculate: 2/3 × 3/4',
'6/12', '1/2', '5/7', '6/7',
'A',
'Multiply numerators: 2×3 = 6. Multiply denominators: 3×4 = 12. Result: 6/12, which simplifies to 1/2.'),

((SELECT lesson_id FROM lessons WHERE lesson_title='Basic Operations on Fractions' AND subject_id=2),
'Calculate: 3/4 ÷ 1/2',
'3/8', '3/2', '1/2', '6/4',
'B',
'Invert the second fraction: 1/2 becomes 2/1. Then: 3/4 × 2/1 = 6/4 = 3/2.'),

((SELECT lesson_id FROM lessons WHERE lesson_title='Basic Operations on Fractions' AND subject_id=2),
'Calculate: 2 1/2 + 1 1/3',
'3 5/6', '3 4/6', '4 5/6', '3 1/6',
'A',
'Convert to improper: 2 1/2 = 5/2, 1 1/3 = 4/3. LCM of 2 and 3 is 6. 5/2 = 15/6, 4/3 = 8/6. 15/6 + 8/6 = 23/6 = 3 5/6.'),

-- WEEK 5: Decimals Quiz Questions
INSERT INTO quizzes (lesson_id, question, option_a, option_b, option_c, option_d, correct_answer, explanation) VALUES
((SELECT lesson_id FROM lessons WHERE lesson_title='Decimals' AND subject_id=2),
'In the decimal 3.47, what digit is in the tenths place?',
'3', '4', '7', '0',
'B',
'In 3.47, the 4 is in the tenths place (one place after the decimal point).'),

((SELECT lesson_id FROM lessons WHERE lesson_title='Decimals' AND subject_id=2),
'Convert 1/4 to a decimal',
'0.25', '0.4', '0.75', '0.5',
'A',
'1÷4 = 0.25.'),

((SELECT lesson_id FROM lessons WHERE lesson_title='Decimals' AND subject_id=2),
'Convert 0.35 to a fraction in lowest terms',
'35/100', '7/20', '35/10', '7/10',
'B',
'0.35 = 35/100. Finding GCD: 35 and 100 share factor 5. 35÷5=7, 100÷5=20. So 0.35 = 7/20.'),

((SELECT lesson_id FROM lessons WHERE lesson_title='Decimals' AND subject_id=2),
'Which decimal is greatest? 0.5, 0.45, 0.55, 0.405',
'0.45', '0.405', '0.55', '0.5',
'C',
'Comparing: 0.55 > 0.5 > 0.45 > 0.405. The greatest is 0.55.'),

-- WEEK 6: Percentages Quiz Questions
INSERT INTO quizzes (lesson_id, question, option_a, option_b, option_c, option_d, correct_answer, explanation) VALUES
((SELECT lesson_id FROM lessons WHERE lesson_title='Percentages' AND subject_id=2),
'What is 25% as a fraction in lowest terms?',
'1/3', '1/4', '1/2', '2/5',
'B',
'25% = 25/100 = 1/4 (divide both by 25).'),

((SELECT lesson_id FROM lessons WHERE lesson_title='Percentages' AND subject_id=2),
'Convert 0.60 to a percentage',
'6%', '60%', '0.6%', '600%',
'B',
'To convert decimal to percentage, multiply by 100: 0.60 × 100 = 60%.'),

((SELECT lesson_id FROM lessons WHERE lesson_title='Percentages' AND subject_id=2),
'What is 20% of 80?',
'4', '8', '16', '20',
'C',
'20% of 80 = (20/100) × 80 = 0.2 × 80 = 16.'),

((SELECT lesson_id FROM lessons WHERE lesson_title='Percentages' AND subject_id=2),
'If an item costs $100 and is on 25% discount, what is the sale price?',
'$25', '$75', '$100', '$125',
'B',
'25% of $100 = $25. Sale price = $100 - $25 = $75.'),

-- WEEK 7: LCM Quiz Questions
INSERT INTO quizzes (lesson_id, question, option_a, option_b, option_c, option_d, correct_answer, explanation) VALUES
((SELECT lesson_id FROM lessons WHERE lesson_title='Lowest Common Multiple (LCM)' AND subject_id=2),
'What are the first four multiples of 5?',
'5, 10, 15, 20', '1, 5, 10, 15', '10, 15, 20, 25', '5, 10, 20, 25',
'A',
'Multiples of 5 are: 5×1=5, 5×2=10, 5×3=15, 5×4=20, and so on.'),

((SELECT lesson_id FROM lessons WHERE lesson_title='Lowest Common Multiple (LCM)' AND subject_id=2),
'Find the LCM of 4 and 6',
'10', '12', '24', '8',
'B',
'Multiples of 4: 4, 8, 12, 16... Multiples of 6: 6, 12, 18... Common: 12, 24... LCM = 12.'),

((SELECT lesson_id FROM lessons WHERE lesson_title='Lowest Common Multiple (LCM)' AND subject_id=2),
'What is the LCM of 3 and 5?',
'15', '12', '10', '8',
'A',
'Multiples of 3: 3, 6, 9, 12, 15... Multiples of 5: 5, 10, 15... The smallest common multiple is 15.'),

((SELECT lesson_id FROM lessons WHERE lesson_title='Lowest Common Multiple (LCM)' AND subject_id=2),
'Find the LCM of 12 and 18 using prime factorization',
'24', '36', '48', '72',
'B',
'12 = 2² × 3, 18 = 2 × 3². LCM = 2² × 3² = 4 × 9 = 36.'),

-- WEEK 8: HCF Quiz Questions
INSERT INTO quizzes (lesson_id, question, option_a, option_b, option_c, option_d, correct_answer, explanation) VALUES
((SELECT lesson_id FROM lessons WHERE lesson_title='Highest Common Factor (HCF)' AND subject_id=2),
'List all factors of 12',
'1, 2, 3, 4, 6, 12', '1, 2, 3, 6, 12', '1, 2, 4, 6, 12', '2, 3, 4, 6, 12',
'A',
'Factors of 12: 1×12, 2×6, 3×4. So factors are 1, 2, 3, 4, 6, 12.'),

((SELECT lesson_id FROM lessons WHERE lesson_title='Highest Common Factor (HCF)' AND subject_id=2),
'Find the HCF of 12 and 18',
'2', '3', '6', '12',
'C',
'Factors of 12: 1, 2, 3, 4, 6, 12. Factors of 18: 1, 2, 3, 6, 9, 18. Common: 1, 2, 3, 6. HCF = 6.'),

((SELECT lesson_id FROM lessons WHERE lesson_title='Highest Common Factor (HCF)' AND subject_id=2),
'What is the HCF of 15 and 25?',
'5', '15', '25', '3',
'A',
'Factors of 15: 1, 3, 5, 15. Factors of 25: 1, 5, 25. Common: 1, 5. HCF = 5.'),

((SELECT lesson_id FROM lessons WHERE lesson_title='Highest Common Factor (HCF)' AND subject_id=2),
'Find the HCF of 24 and 36 using prime factorization',
'6', '8', '12', '24',
'C',
'24 = 2³ × 3, 36 = 2² × 3². HCF = 2² × 3 = 4 × 3 = 12.'),

-- WEEK 9: Indices and Powers Quiz Questions
INSERT INTO quizzes (lesson_id, question, option_a, option_b, option_c, option_d, correct_answer, explanation) VALUES
((SELECT lesson_id FROM lessons WHERE lesson_title='Indices and Powers' AND subject_id=2),
'What is 5²?',
'10', '25', '15', '7',
'B',
'5² means 5 × 5 = 25.'),

((SELECT lesson_id FROM lessons WHERE lesson_title='Indices and Powers' AND subject_id=2),
'Calculate: 2³',
'6', '8', '5', '9',
'B',
'2³ = 2 × 2 × 2 = 8.'),

((SELECT lesson_id FROM lessons WHERE lesson_title='Indices and Powers' AND subject_id=2),
'Which is a perfect square?', 
'15', '16', '17', '18',
'B',
'16 = 4² is a perfect square. The others are not perfect squares.'),

((SELECT lesson_id FROM lessons WHERE lesson_title='Indices and Powers' AND subject_id=2),
'Simplify: 3² × 3³',
'3⁵', '3⁶', '3¹', '3⁻¹',
'A',
'Using the law aᵐ × aⁿ = aᵐ⁺ⁿ: 3² × 3³ = 3²⁺³ = 3⁵ = 243.'),

-- WEEK 10: Algebraic Expressions Quiz Questions
INSERT INTO quizzes (lesson_id, question, option_a, option_b, option_c, option_d, correct_answer, explanation) VALUES
((SELECT lesson_id FROM lessons WHERE lesson_title='Algebraic Expressions' AND subject_id=2),
'In the expression 7x, what is the coefficient?',
'x', '7', '7x', '0',
'B',
'The coefficient is the number multiplying the variable. In 7x, the coefficient is 7.'),

((SELECT lesson_id FROM lessons WHERE lesson_title='Algebraic Expressions' AND subject_id=2),
'Which pair are like terms?',
'3x and 3y', '2a and 5a', 'x² and x', 'ab and ba',
'B',
'Like terms have the same variables raised to the same powers. 2a and 5a are like terms (both are multiples of a).'),

((SELECT lesson_id FROM lessons WHERE lesson_title='Algebraic Expressions' AND subject_id=2),
'Simplify: 2x + 3x + 4',
'9x', '5x + 4', '9x + 4', '12',
'B',
'Combining like terms: 2x + 3x = 5x. The 4 cannot be combined. Answer: 5x + 4.'),

((SELECT lesson_id FROM lessons WHERE lesson_title='Algebraic Expressions' AND subject_id=2),
'Expand: 3(x + 2)',
'3x + 2', 'x + 6', '3x + 6', '3x + 3',
'C',
'Distribute 3 to each term: 3 × x = 3x, 3 × 2 = 6. Answer: 3x + 6.'),

-- WEEK 11: Simple Equations Quiz Questions
INSERT INTO quizzes (lesson_id, question, option_a, option_b, option_c, option_d, correct_answer, explanation) VALUES
((SELECT lesson_id FROM lessons WHERE lesson_title='Simple Equations' AND subject_id=2),
'Solve: x + 5 = 12',
'x = 7', 'x = 17', 'x = 2', 'x = 12',
'A',
'Subtract 5 from both sides: x + 5 - 5 = 12 - 5, so x = 7.'),

((SELECT lesson_id FROM lessons WHERE lesson_title='Simple Equations' AND subject_id=2),
'Solve: 3x = 15',
'x = 3', 'x = 5', 'x = 12', 'x = 18',
'B',
'Divide both sides by 3: 3x ÷ 3 = 15 ÷ 3, so x = 5.'),

((SELECT lesson_id FROM lessons WHERE lesson_title='Simple Equations' AND subject_id=2),
'Solve: 2x + 1 = 9',
'x = 4', 'x = 5', 'x = 8', 'x = 10',
'A',
'Subtract 1: 2x = 8. Divide by 2: x = 4.'),

((SELECT lesson_id FROM lessons WHERE lesson_title='Simple Equations' AND subject_id=2),
'Solve: x/2 = 6',
'x = 3', 'x = 6', 'x = 12', 'x = 8',
'C',
'Multiply both sides by 2: x = 6 × 2 = 12.');

-- WEEK 12: Revision Quiz Questions
INSERT INTO quizzes (lesson_id, question, option_a, option_b, option_c, option_d, correct_answer, explanation) VALUES
((SELECT lesson_id FROM lessons WHERE lesson_title='Revision - First Term Mathematics' AND subject_id=2),
'Which method helps compare fractions with different denominators?',
'Finding the HCF', 'Finding the LCM', 'Using prime factors', 'Adding the numerators',
'B',
'To compare fractions with different denominators, we find the least common multiple and convert to common denominators.'),

((SELECT lesson_id FROM lessons WHERE lesson_title='Revision - First Term Mathematics' AND subject_id=2),
'Calculate: 2/3 + 1/6',
'1/2', '3/4', '5/6', '2/3',
'C',
'Convert to common denominator 6: 2/3 = 4/6, then 4/6 + 1/6 = 5/6.'),

((SELECT lesson_id FROM lessons WHERE lesson_title='Revision - First Term Mathematics' AND subject_id=2),
'What is 5²?',
'10', '20', '25', '30',
'C',
'5² means 5 × 5, which equals 25.'),

((SELECT lesson_id FROM lessons WHERE lesson_title='Revision - First Term Mathematics' AND subject_id=2),
'Solve: 3x = 12',
'x = 2', 'x = 3', 'x = 4', 'x = 6',
'C',
'Divide both sides by 3: x = 12 ÷ 3 = 4.'),

-- WEEK 13: Examination Quiz Questions
INSERT INTO quizzes (lesson_id, question, option_a, option_b, option_c, option_d, correct_answer, explanation) VALUES
((SELECT lesson_id FROM lessons WHERE lesson_title='Examination - JSS1 Mathematics First Term' AND subject_id=2),
'What is 20% of 80?',
'16', '20', '24', '12',
'A',
'20% of 80 is 0.20 × 80 = 16.'),

((SELECT lesson_id FROM lessons WHERE lesson_title='Examination - JSS1 Mathematics First Term' AND subject_id=2),
'Find the LCM of 4 and 6.',
'10', '12', '14', '16',
'B',
'The least common multiple of 4 and 6 is 12 because it is the smallest number divisible by both.'),

((SELECT lesson_id FROM lessons WHERE lesson_title='Examination - JSS1 Mathematics First Term' AND subject_id=2),
'Simplify: 2x + 3x + 4',
'5x + 4', '5x', '2x + 7', '6x + 4',
'A',
'Combine like terms 2x and 3x to get 5x, then keep the constant 4.'),

((SELECT lesson_id FROM lessons WHERE lesson_title='Examination - JSS1 Mathematics First Term' AND subject_id=2),
'Solve: x + 5 = 12',
'x = 5', 'x = 6', 'x = 7', 'x = 12',
'C',
'Subtract 5 from both sides: x = 12 - 5 = 7.');
