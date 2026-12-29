
package com.carwash;


public class booking {
    private String customerName;
    private String companyName;
    private String vehicleType;
    private String plateNumber;
    private String service;
    private String bookingDate;
    private String bookingTime;
    private String status;

public booking(String customerName, String companyName,
               String vehicleType, String plateNumber,
               String service, String bookingDate,
               String bookingTime) {

    this.customerName = customerName;
    this.companyName = companyName;
    this.vehicleType = vehicleType;
    this.plateNumber = plateNumber;
    this.service = service;
    this.bookingDate = bookingDate;
    this.bookingTime = bookingTime;
    this.status = "Pending";
}

public void displayBooking() {
    System.out.println("Customer: " + customerName);
    System.out.println("Company: " + companyName);
    System.out.println("Vehicle: " + vehicleType);
    System.out.println("Plate Number: " + plateNumber);
    System.out.println("Service: " + service);
    System.out.println("Date: " + bookingDate);
    System.out.println("Time: " + bookingTime);
    System.out.println("Status: " + status);
}

public void updateStatus(String status) {
    this.status = status;
}

}
