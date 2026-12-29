package com.carwash;

import java.io.IOException;

import jakarta.servlet.ServletException;

import jakarta.servlet.annotation.WebServlet;

import jakarta.servlet.http.HttpServlet;

import jakarta.servlet.http.HttpServletRequest;

import jakarta.servlet.http.HttpServletResponse;

import jakarta.servlet.http.HttpSession;

@WebServlet("/companyregisterservlet")

public class companyregisterservlet extends HttpServlet {

    @Override

    protected void doPost(HttpServletRequest request, HttpServletResponse response)

            throws ServletException, IOException {

        request.setCharacterEncoding("UTF-8");

        String companyName = request.getParameter("companyName");

        String ownerName = request.getParameter("ownerName");

        String email = request.getParameter("email");

        String phone = request.getParameter("phone");

        String address = request.getParameter("address");

        String username = request.getParameter("username");

        String password = request.getParameter("password");

        HttpSession session = request.getSession();

        session.setAttribute("companyName", companyName);

        session.setAttribute("ownerName", ownerName);

        session.setAttribute("email", email);

        session.setAttribute("phone", phone);

        session.setAttribute("address", address);

        session.setAttribute("username", username);

        response.setContentType("text/html;charset=UTF-8");

        response.getWriter().println("<h2>Company Registration Successful!</h2>");

        response.getWriter().println("<p>Welcome, " + companyName + "</p>");

        response.getWriter().println("<a href='company-dashboard.html'>Go to Company Dashboard</a>");

    }

}