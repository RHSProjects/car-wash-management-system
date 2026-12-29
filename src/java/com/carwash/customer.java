package com.carwash;

public class customer extends user {

private String fullName;
private String email;
private String phone;
private String address;

public customer(String fullName, String email, String phone,
                String address, String username, String password) {

    super(username, password);

    this.fullName = fullName;
    this.email = email;
    this.phone = phone;
    this.address = address;
}

public void displayCustomer() {
    System.out.println("Customer Name: " + fullName);
    System.out.println("Email: " + email);
    System.out.println("Phone: " + phone);
    System.out.println("Address: " + address);
}
@Override
public void displayuser() {

    System.out.println("Customer: " + fullName);

}

}
