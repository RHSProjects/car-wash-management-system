package com.carwash;

public class admin extends user {

private String adminName;

public admin(String adminName, String username, String password) {
    super(username, password);
    this.adminName = adminName;
}

public void displayAdmin() {
    System.out.println("Admin Name: " + adminName);
}

public void manageSystem() {
    System.out.println("Admin is managing the system.");
}

@Override
public void displayuser() {
System.out.println("Admin: " + adminName);
}
}
