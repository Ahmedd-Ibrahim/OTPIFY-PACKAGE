#!/bin/bash

# OTP Events Control System Test Runner
# This script runs all tests for the Otpify package

echo "🧪 Running OTP Events Control System Tests"
echo "=========================================="

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Check if composer is installed
if ! command -v composer &> /dev/null; then
    echo -e "${RED}❌ Composer is not installed. Please install Composer first.${NC}"
    exit 1
fi

# Check if PHP is installed
if ! command -v php &> /dev/null; then
    echo -e "${RED}❌ PHP is not installed. Please install PHP first.${NC}"
    exit 1
fi

echo -e "${BLUE}📦 Installing dependencies...${NC}"
composer install --no-interaction --prefer-dist --optimize-autoloader

if [ $? -ne 0 ]; then
    echo -e "${RED}❌ Failed to install dependencies${NC}"
    exit 1
fi

echo -e "${GREEN}✅ Dependencies installed successfully${NC}"

# Run tests
echo -e "${BLUE}🧪 Running tests...${NC}"
echo ""

# Run Unit Tests
echo -e "${YELLOW}📋 Running Unit Tests...${NC}"
./vendor/bin/phpunit tests/Unit --colors=always --testdox

if [ $? -ne 0 ]; then
    echo -e "${RED}❌ Unit tests failed${NC}"
    exit 1
fi

echo ""

# Run Feature Tests
echo -e "${YELLOW}📋 Running Feature Tests...${NC}"
./vendor/bin/phpunit tests/Feature --colors=always --testdox

if [ $? -ne 0 ]; then
    echo -e "${RED}❌ Feature tests failed${NC}"
    exit 1
fi

echo ""

# Run Integration Tests
echo -e "${YELLOW}📋 Running Integration Tests...${NC}"
./vendor/bin/phpunit tests/Integration --colors=always --testdox

if [ $? -ne 0 ]; then
    echo -e "${RED}❌ Integration tests failed${NC}"
    exit 1
fi

echo ""

# Run All Tests
echo -e "${YELLOW}📋 Running All Tests...${NC}"
./vendor/bin/phpunit --colors=always --testdox

if [ $? -ne 0 ]; then
    echo -e "${RED}❌ Some tests failed${NC}"
    exit 1
fi

echo ""
echo -e "${GREEN}🎉 All tests passed successfully!${NC}"
echo -e "${BLUE}📊 Test Summary:${NC}"
echo "  ✅ Unit Tests: EventController, DispatchesOtpEvents"
echo "  ✅ Feature Tests: Artisan Commands, Complete System"
echo "  ✅ Integration Tests: EmailDriver Events"
echo ""
echo -e "${GREEN}🚀 The OTP Events Control System is working perfectly!${NC}"
