package com.carwash;

import java.io.IOException;

import jakarta.servlet.ServletException;

import jakarta.servlet.annotation.WebServlet;

import jakarta.servlet.http.HttpServlet;

import jakarta.servlet.http.HttpServletRequest;

import jakarta.servlet.http.HttpServletResponse;

import jakarta.servlet.http.HttpSession;

@WebServlet("/staffregisterservlet")

public class staffregisterservlet extends HttpServlet {

    @Override

    protected void doPost(HttpServletRequest request, HttpServletResponse response)

            throws ServletException, IOException {

        request.setCharacterEncoding("UTF-8");

        String fullName = request.getParameter("fullName");

        String email = request.getParameter("email");

        String phone = request.getParameter("phone");

        String username = request.getParameter("username");

        String password = request.getParameter("password");

        HttpSession session = request.getSession();

        session.setAttribute("staffName", fullName);

        session.setAttribute("staffEmail", email);

        session.setAttribute("staffPhone", phone);

        session.setAttribute("staffUsername", username);

        response.setContentType("text/html;charset=UTF-8");

        response.getWriter().println("<h2>Staff Registration Successful!</h2>");

        response.getWriter().println("<p>Welcome, " + fullName + "</p>");

        response.getWriter().println("<a href='staff-dashboard.html'>Go to Staff Dashboard</a>");

    }

}