# Question 3 – Polymorphism (Checkout Payment Methods)

// Name: Nana Abena Frema Agyemang
// Student ID: 22451577
// Question: 3 - Polymorphism

## Description

This program demonstrates polymorphism in PHP using an interface called `PaymentMethod`.

It supports four payment methods:
- Mobile Money
- Card Payment
- Cash Payment
- Bank Transfer

Each payment method implements the same interface but calculates its own transaction fee.

## How Polymorphism Works

The `checkout()` function accepts any object that implements the `PaymentMethod` interface.

It calls `getName()` and `getFee()` without checking the specific class of the object.

Each class provides its own implementation of these methods. Therefore, the same checkout function produces different results depending on the payment object passed to it.

This demonstrates polymorphism because different objects respond differently to the same method calls.

## Adding a New Payment Method

To support a new payment method, such as a Gift Voucher, I would create a new `GiftVoucher` class that implements the `PaymentMethod` interface.

The new class would implement:
- `getName()`
- `getFee()`

I would then create a Gift Voucher object and add it to the payment array in `index.php`.

I would not need to change the existing `checkout()` function or the other payment classes.

This makes the program flexible, reusable and easier to maintain.

## Testing

The program tests:
- Mobile Money payment with a 1% fee.
- Card payment with a 2.5% fee.
- Cash payment with no fee.
- Bank transfer with a fixed GHS 3.50 fee.
- Invalid mobile money phone number using try/catch.

All four payment methods are tested with an amount of GHS 200.00.