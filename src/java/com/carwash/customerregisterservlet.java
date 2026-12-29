package com.carwash;

import java.io.IOException;

import jakarta.servlet.ServletException;

import jakarta.servlet.annotation.WebServlet;

import jakarta.servlet.http.HttpServlet;

import jakarta.servlet.http.HttpServletRequest;

import jakarta.servlet.http.HttpServletResponse;

import jakarta.servlet.http.HttpSession;

@WebServlet(name = "customerregisterservlet", urlPatterns = {"/customerregisterservlet"})

public class customerregisterservlet extends HttpServlet {

    @Override

    protected void doPost(HttpServletRequest request, HttpServletResponse response)

            throws ServletException, IOException {

        request.setCharacterEncoding("UTF-8");

        String fullName = request.getParameter("fullName");

        String email = request.getParameter("email");

        String phone = request.getParameter("phone");

        String address = request.getParameter("address");

        String username = request.getParameter("username");

        String password = request.getParameter("password");

        String confirmPassword = request.getParameter("confirmPassword");

        response.setContentType("text/html;charset=UTF-8");

        if (!password.equals(confirmPassword)) {

            response.getWriter().println("<h2>Passwords do not match!</h2>");

            response.getWriter().println("<a href='customer-register.html'>Try Again</a>");

            return;

        }

        customer newCustomer = new customer(

                fullName, email, phone, address, username, password

        );

        HttpSession session = request.getSession();

        session.setAttribute("customer", newCustomer);

        response.getWriter().println("<h2>Registration Successful!</h2>");

        response.getWriter().println("<p>Welcome, " + fullName + "</p>");

        response.getWriter().println("<a href='customer-dashboared.html'>Go to Customer Dashboard</a>");

    }
}