
package com.carwash;


public class company {
    private String companyName;
private String ownerName;
private String email;
private String phone;
private String location;

public company(String companyName, String ownerName,
               String email, String phone, String location) {

    this.companyName = companyName;
    this.ownerName = ownerName;
    this.email = email;
    this.phone = phone;
    this.location = location;
}

public void displayCompany() {
    System.out.println("Company Name: " + companyName);
    System.out.println("Owner Name: " + ownerName);
    System.out.println("Email: " + email);
    System.out.println("Phone: " + phone);
    System.out.println("Location: " + location);
}

}
