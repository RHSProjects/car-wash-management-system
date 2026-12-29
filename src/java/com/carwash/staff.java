
package com.carwash;

public class staff extends user {

    private String staffName;

    private String phone;

    private String position;

    private String companyName;

    public staff(String staffName, String phone,

                 String position, String companyName,

                 String username, String password) {

        super(username, password);

        this.staffName = staffName;

        this.phone = phone;

        this.position = position;

        this.companyName = companyName;

    }

    public void displayStaff() {

        System.out.println("Staff Name: " + staffName);

        System.out.println("Phone: " + phone);

        System.out.println("Position: " + position);

        System.out.println("Company: " + companyName);

    }

    @Override
    public void displayuser() {
    System.out.println("Staff: " + staffName);
}
}