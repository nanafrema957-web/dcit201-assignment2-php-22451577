# Question 2 – Inheritance

**Name:** Nana Abena Frema Agyemang  
**Student ID:** 22451577  
**Course:** DCIT 201

## Description

This question demonstrates object-oriented programming inheritance in PHP. A parent class called `Product` contains common product information and methods. Other classes inherit from it and add their own properties and functionality.

## Classes Created

### 1. Product

The parent class contains:
- Protected properties: `$name` and `$price`.
- Private property: `$sku`.
- `getSku()` to retrieve the product SKU.
- `getPrice()` to retrieve the product price.
- `getSummary()` to display product information.
- `applyDiscount()` to reduce the product price by a percentage.

### 2. FoodItem

`FoodItem` extends `Product` and adds an expiry date.

It includes:
- `isExpired()` to check whether the food item has expired.
- An overridden `getSummary()` method that adds the expiry date.

### 3. ElectronicItem

`ElectronicItem` extends `Product` and adds a warranty period in months.

It overrides `getSummary()` to include the warranty information.

### 4. SmartPhone

`SmartPhone` extends `ElectronicItem` and adds storage capacity in GB.

It overrides `getSummary()` to include the phone's storage capacity.

## Understanding Protected and Private Properties

A `SmartPhone` object can access `$this->name` because the property is declared as `protected` in the `Product` class. Protected properties can be accessed inside the class and its subclasses, including indirect subclasses.

However, `SmartPhone` cannot directly access `$this->sku` because it is declared as `private`. Private properties can only be accessed inside the class where they are declared.

The smartphone can retrieve the SKU by calling the inherited public method `getSku()`.

## Understanding the Final Method

The `getSku()` method in `Product` is declared as `final`.

This means subclasses cannot override or redefine the method.

When I temporarily attempted to override `getSku()` inside `FoodItem`, PHP produced an error:

`Fatal error: Cannot override final method Product::getSku()`

This demonstrates that the final keyword prevents subclasses from changing the implementation of the method.

## Testing

The `index.php` file tests the following:

- Creation of two food items.
- Creation of an electronic item and a smartphone.
- Display of product summaries.
- Checking expired and unexpired food items.
- Applying a 10% discount to a smartphone.
- Testing inheritance using `instanceof`.
- Checking parent classes using `get_parent_class()`.

## Conclusion

The program demonstrates inheritance, encapsulation, method overriding, protected and private access modifiers, and final methods in PHP.