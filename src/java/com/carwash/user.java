
package com.carwash;


public class user {
    protected String password;
    protected String username;
    
public user(String username, String password) {
    this.username = username;
    this.password = password;
}

public void displayuser() {
    System.out.println("username: " +username);
}
}

