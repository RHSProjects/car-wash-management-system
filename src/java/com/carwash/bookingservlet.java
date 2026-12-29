package com.carwash;

import java.io.IOException;

import jakarta.servlet.ServletException;

import jakarta.servlet.annotation.WebServlet;

import jakarta.servlet.http.HttpServlet;

import jakarta.servlet.http.HttpServletRequest;

import jakarta.servlet.http.HttpServletResponse;

import jakarta.servlet.http.HttpSession;

@WebServlet("/bookingservlet")

public class bookingservlet extends HttpServlet {

    @Override

    protected void doPost(HttpServletRequest request, HttpServletResponse response)

            throws ServletException, IOException {

        request.setCharacterEncoding("UTF-8");

        String customerName = request.getParameter("customerName");

        String service = request.getParameter("service");

        String date = request.getParameter("date");

        String time = request.getParameter("time");

        HttpSession session = request.getSession();

        session.setAttribute("customerName", customerName);

        session.setAttribute("service", service);

        session.setAttribute("date", date);

        session.setAttribute("time", time);

        response.setContentType("text/html;charset=UTF-8");

        response.getWriter().println("<h2>Booking Successful!</h2>");

        response.getWriter().println("<p>Thank you, " + customerName + "</p>");

        response.getWriter().println("<a href='receipt.html'>View Receipt</a>");

    }

}
