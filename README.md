# Edflex - Backend developer technical test

## Introduction

This is a technical test for backend developer position at Edflex. The test is designed to assess your ability to correct and write clean, efficient and maintainable code.

## Prerequisites

- SSH key on Github account
- PHP8.2-cli
- Make

## Instructions

- Clone this repository on local
- Run `make install` to install the dependencies
- Run `make run`
  - You might see the following output if the **setup is correct**
  ```shell
  Validating test...
  ❌ Course not found
  ❌ Category Backend not found
  ❌ Category PHP not found
  ❌ Course not added to instructor
  ❌ Category Backend not found by name
  
  ❌ Some tests failed
  ```
  
## TODO - 1h maximum
- Correct the code in the `src` directory
  - You have to follow the PSR12 rules
  - You can use all the PHP <8.2 features
  - You can modify the existing files without the "DO NOT MODIFY THIS FILE" comment
- Write your code in a clean, efficient and maintainable way
  - **Write the `App\UI\Http\CreateCourseController` file**
  - **Write the `App\Infrastructure\Persistence\FakeCategoryRepository::getByName()` method**
  - You can modify the existing files without the "DO NOT MODIFY THIS FILE" comment
  - You can add new files
  - You can move files to other directories
  - You can add code in src/index.php but not modifying the existing code
- Run `make run` to run the application
  - If you see the following output, you have successfully completed the test
  ```shell
  Validating test...
  ✅ Course found
  ✅ Category Backend found and course well added
  ✅ Category PHP found and course well added
  ✅ Course added to instructor
  ✅ Category Backend found by name
  
  🎉 All tests passed!
  ```
- Create a branch with your name as `john-doe`
- Commit your code
  - Your commit message should be clear and concise
  - You can do multiple commits
- Push your branch
- **DO NOT CREATE A PULL REQUEST**
- Notify us
- Wait for our feedback
- Good luck!
