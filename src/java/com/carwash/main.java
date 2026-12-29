
package com.carwash;


public class main {
    public static void main(String[] args) {

   customer customer = new customer(
            "Hannah fisehatsion",
            "samiya@gmail.com",
            "0911000000",
            "Addis Ababa",
            "samiya",
            "12345"
    );

    company company = new company(
            "Premium Car Wash",
            "Abebe Bekele",
            "premium@gmail.com",
            "0911556677",
            "Bole"
    );

     services services = new services ("Full Car Wash", 400);

    booking booking = new booking(
            "Hannah fisehatsion",
            "Premium Car Wash",
            "Toyota",
            "AA12345",
            "Full Car Wash",
            "20/12/2026",
            "10:00 AM"
    );

    staff staff = new staff(

    "Abebe Bekele",
    "0911223344",
    "Cleaner",
    "Premium Car Wash",
    "abebe",
    "12345"

);

  admin admin = new admin(

    "Hannah Fisehatsion",
    "admin",
    "12345"

);
    
    System.out.println("===== CUSTOMER INFORMATION =====");
    customer.displayCustomer();

    System.out.println("\n===== COMPANY INFORMATION =====");
    company.displayCompany();

    System.out.println("\n===== SERVICE INFORMATION =====");
    services.displayServices();

    System.out.println("\n===== BOOKING INFORMATION =====");
    booking.displayBooking();
    
    System.out.println("\n===== STAFF INFORMATION =====");
    staff.displayStaff();

    System.out.println("\n===== ADMIN INFORMATION =====");
    admin.displayAdmin();
    admin.manageSystem();
}

}
