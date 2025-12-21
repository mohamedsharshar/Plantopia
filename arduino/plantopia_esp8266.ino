#include <ESP8266WiFi.h>
#include <ESP8266WebServer.h>
#include "DHT.h"

// --- إعدادات الواي فاي ---
const char* ssid = "shsh";         // غير اسم الشبكة
const char* password = "11111111"; // غير الباسورد

// --- إعدادات الأطراف (Pins) ---
#define DHTPIN D4
#define DHTTYPE DHT11
#define SOIL_PIN A0
#define PUMP_PIN D5

// --- إعدادات المعايرة ---
const int DryValue = 1024;
const int WetValue = 300;

// --- إعدادات نسبة الرطوبة للتشغيل التلقائي ---
const int DRY_THRESHOLD = 30;   // تحت 30% = جافة = شغّل البمب
const int WET_THRESHOLD = 60;   // فوق 60% = مبلولة = وقّف البمب

// --- المتغيرات العامة ---
DHT dht(DHTPIN, DHTTYPE);
ESP8266WebServer server(80);

float temperature = 0;
float humidity = 0;
int moisturePercent = 0;
bool pumpStatus = false;

// متغير للتحكم في الوضع (تلقائي أو يدوي)
bool manualMode = false;
unsigned long manualModeStartTime = 0;
const unsigned long MANUAL_MODE_DURATION = 60000; // 60 ثانية ثم يرجع للوضع التلقائي

void setup() {
  Serial.begin(115200);
  delay(100);
  
  // إعداد الحساسات
  dht.begin();
  pinMode(PUMP_PIN, OUTPUT);
  digitalWrite(PUMP_PIN, HIGH); // الريلاي OFF (Active LOW)
  
  // الاتصال بالواي فاي
  Serial.println();
  Serial.print("Connecting to WiFi: ");
  Serial.println(ssid);
  
  WiFi.begin(ssid, password);
  
  while (WiFi.status() != WL_CONNECTED) {
    delay(500);
    Serial.print(".");
  }
  
  Serial.println();
  Serial.println("=================================");
  Serial.println("WiFi Connected Successfully!");
  Serial.print("IP Address: ");
  Serial.println(WiFi.localIP());
  Serial.println("=================================");
  
  // إعداد الـ Routes
  server.on("/", handleRoot);
  server.on("/data", handleData);
  server.on("/pump/on", handlePumpOn);
  server.on("/pump/off", handlePumpOff);
  server.on("/mode/auto", handleAutoMode);
  server.on("/mode/manual", handleManualMode);
  
  server.begin();
  Serial.println("HTTP Server Started!");
}

void loop() {
  server.handleClient();
  
  // قراءة الحساسات
  readSensors();
  
  // التحقق من انتهاء وقت الوضع اليدوي
  if (manualMode && (millis() - manualModeStartTime > MANUAL_MODE_DURATION)) {
    manualMode = false;
    Serial.println(">>> Manual mode expired, switching to AUTO mode");
  }
  
  // التحكم التلقائي في المضخة (فقط لو مش في الوضع اليدوي)
  if (!manualMode) {
    autoPumpControl();
  }
  
  delay(1000);
}

void readSensors() {
  float h = dht.readHumidity();
  float t = dht.readTemperature();
  int soilValue = analogRead(SOIL_PIN);
  
  if (!isnan(h)) humidity = h;
  if (!isnan(t)) temperature = t;
  
  moisturePercent = map(soilValue, DryValue, WetValue, 0, 100);
  moisturePercent = constrain(moisturePercent, 0, 100);
  
  // طباعة للمراقبة
  Serial.print("Temp: "); Serial.print(temperature); Serial.print("C | ");
  Serial.print("Hum: "); Serial.print(humidity); Serial.print("% | ");
  Serial.print("Soil: "); Serial.print(moisturePercent); Serial.print("% | ");
  Serial.print("Pump: "); Serial.print(pumpStatus ? "ON" : "OFF"); Serial.print(" | ");
  Serial.println(manualMode ? "MANUAL" : "AUTO");
}

void autoPumpControl() {
  // التربة جافة = شغّل البمب
  if (moisturePercent < DRY_THRESHOLD) {
    if (!pumpStatus) {
      digitalWrite(PUMP_PIN, LOW);
      pumpStatus = true;
      Serial.println(">>> AUTO: PUMP ON - Soil is DRY");
    }
  } 
  // التربة مبلولة = وقّف البمب
  else if (moisturePercent > WET_THRESHOLD) {
    if (pumpStatus) {
      digitalWrite(PUMP_PIN, HIGH);
      pumpStatus = false;
      Serial.println(">>> AUTO: PUMP OFF - Soil is WET");
    }
  }
}

// الصفحة الرئيسية
void handleRoot() {
  String html = "<!DOCTYPE html><html><head>";
  html += "<meta charset='UTF-8'>";
  html += "<meta name='viewport' content='width=device-width, initial-scale=1'>";
  html += "<title>Plantopia Sensor</title>";
  html += "<style>";
  html += "body{font-family:Arial;background:#1B5E20;color:white;text-align:center;padding:20px;}";
  html += ".card{background:#2E8B57;border-radius:15px;padding:20px;margin:10px;display:inline-block;min-width:150px;}";
  html += ".value{font-size:2em;font-weight:bold;}";
  html += ".btn{background:#32CD32;border:none;padding:15px 30px;border-radius:10px;color:white;font-size:1.2em;margin:10px;cursor:pointer;}";
  html += ".btn:hover{background:#228B22;}";
  html += ".btn-off{background:#dc3545;}";
  html += ".mode{background:#ffc107;color:#000;padding:10px 20px;border-radius:20px;display:inline-block;margin:10px;}";
  html += "</style></head><body>";
  html += "<h1>🌱 Plantopia Sensor</h1>";
  html += "<div class='mode'>Mode: " + String(manualMode ? "MANUAL ✋" : "AUTO 🤖") + "</div>";
  html += "<div class='card'><div>🌡️ Temperature</div><div class='value'>" + String(temperature) + "°C</div></div>";
  html += "<div class='card'><div>💧 Humidity</div><div class='value'>" + String(humidity) + "%</div></div>";
  html += "<div class='card'><div>🌱 Soil</div><div class='value'>" + String(moisturePercent) + "%</div></div>";
  html += "<div class='card'><div>💦 Pump</div><div class='value'>" + String(pumpStatus ? "ON" : "OFF") + "</div></div>";
  html += "<br><br>";
  html += "<button class='btn' onclick=\"fetch('/pump/on').then(()=>location.reload())\">💧 Pump ON</button>";
  html += "<button class='btn btn-off' onclick=\"fetch('/pump/off').then(()=>location.reload())\">⏹️ Pump OFF</button>";
  html += "<br>";
  html += "<button class='btn' onclick=\"fetch('/mode/auto').then(()=>location.reload())\">🤖 Auto Mode</button>";
  html += "<br><br><p>API: <a href='/data' style='color:#98FB98'>/data</a></p>";
  html += "<script>setInterval(()=>location.reload(),5000);</script>";
  html += "</body></html>";
  
  server.send(200, "text/html", html);
}

// API للبيانات (JSON)
void handleData() {
  server.sendHeader("Access-Control-Allow-Origin", "*");
  server.sendHeader("Access-Control-Allow-Methods", "GET");
  
  String json = "{";
  json += "\"temperature\":" + String(temperature) + ",";
  json += "\"humidity\":" + String(humidity) + ",";
  json += "\"soilMoisture\":" + String(moisturePercent) + ",";
  json += "\"pumpStatus\":" + String(pumpStatus ? "true" : "false") + ",";
  json += "\"manualMode\":" + String(manualMode ? "true" : "false");
  json += "}";
  
  server.send(200, "application/json", json);
}

// تشغيل المضخة يدوياً
void handlePumpOn() {
  server.sendHeader("Access-Control-Allow-Origin", "*");
  
  // تفعيل الوضع اليدوي
  manualMode = true;
  manualModeStartTime = millis();
  
  // تشغيل البمب
  digitalWrite(PUMP_PIN, LOW);
  pumpStatus = true;
  
  server.send(200, "application/json", "{\"success\":true,\"pump\":\"on\",\"mode\":\"manual\"}");
  Serial.println(">>> MANUAL: PUMP ON");
}

// إيقاف المضخة يدوياً
void handlePumpOff() {
  server.sendHeader("Access-Control-Allow-Origin", "*");
  
  // تفعيل الوضع اليدوي
  manualMode = true;
  manualModeStartTime = millis();
  
  // إيقاف البمب
  digitalWrite(PUMP_PIN, HIGH);
  pumpStatus = false;
  
  server.send(200, "application/json", "{\"success\":true,\"pump\":\"off\",\"mode\":\"manual\"}");
  Serial.println(">>> MANUAL: PUMP OFF");
}

// الرجوع للوضع التلقائي
void handleAutoMode() {
  server.sendHeader("Access-Control-Allow-Origin", "*");
  
  manualMode = false;
  
  server.send(200, "application/json", "{\"success\":true,\"mode\":\"auto\"}");
  Serial.println(">>> Switched to AUTO mode");
}

// تفعيل الوضع اليدوي
void handleManualMode() {
  server.sendHeader("Access-Control-Allow-Origin", "*");
  
  manualMode = true;
  manualModeStartTime = millis();
  
  server.send(200, "application/json", "{\"success\":true,\"mode\":\"manual\"}");
  Serial.println(">>> Switched to MANUAL mode");
}
