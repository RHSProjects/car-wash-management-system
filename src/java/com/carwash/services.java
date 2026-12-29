
package com.carwash;


public class services {
    private String servicesName;
    private double price;

public services(String serviceName, double price) {
    this.servicesName = serviceName;
    this.price = price;
}

public void displayServices() {
    System.out.println("Services: " + servicesName);
    System.out.println("Price: " + price + " ETB");
}
}
