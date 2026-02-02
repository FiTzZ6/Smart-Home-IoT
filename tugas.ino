#include <DHT.h>
#include <ESP8266WiFi.h>
#include <ESP8266HTTPClient.h>

// ===== WIFI =====
const char* ssid = "ssid wifi";
const char* password = "passsword";
const char* serverUrl = "api";

// ===== PIN =====
#define DHTPIN 4        // D2
#define DHTTYPE DHT11

#define BUZZER_SUHU 13  // D7
#define BUZZER_GAS 12   // D6

#define MQ2_ANALOG A0

// ===== PARAMETER =====
float batasSuhu = 32.3;
int gasThreshold = 250;

// ===== OBJEK =====
DHT dht(DHTPIN, DHTTYPE);

// ===== TIMER BEEP GAS =====
unsigned long lastGasBeep = 0;
const unsigned long gasBeepInterval = 400;

void setup() {
  Serial.begin(115200);
  dht.begin();

  pinMode(BUZZER_SUHU, OUTPUT);
  pinMode(BUZZER_GAS, OUTPUT);

  noTone(BUZZER_SUHU);
  noTone(BUZZER_GAS);

  // ===== WIFI CONNECT =====
  WiFi.begin(ssid, password);
  Serial.print("Menghubungkan WiFi");

  while (WiFi.status() != WL_CONNECTED) {
    delay(500);
    Serial.print(".");
  }

  Serial.println("\nWiFi Terhubung");
  Serial.print("IP ESP8266: ");
  Serial.println(WiFi.localIP());

  Serial.println("Sistem DHT11 + MQ-2 + Buzzer Aktif");
}

void loop() {
  float suhu = dht.readTemperature();
  float kelembapan = dht.readHumidity();
  int gasValue = analogRead(MQ2_ANALOG);

  if (isnan(suhu) || isnan(kelembapan)) {
    Serial.println("Gagal membaca DHT11!");
    delay(2000);
    return;
  }

  bool suhuBahaya = suhu >= batasSuhu;
  bool gasBahaya = gasValue >= gasThreshold;
  unsigned long now = millis();

  // ===== MONITOR SERIAL =====
  Serial.print("Suhu: ");
  Serial.print(suhu);
  Serial.print(" °C | Hum: ");
  Serial.print(kelembapan);
  Serial.print(" % | Gas: ");
  Serial.println(gasValue);

  // ===== STATUS SUHU =====
  String statusSuhu;
  if (suhuBahaya) {
    tone(BUZZER_SUHU, 3500);   // nada tinggi, bunyi panjang
    statusSuhu = "BAHAYA";
    Serial.println("⚠️ SUHU TINGGI");
  } else {
    noTone(BUZZER_SUHU);
    statusSuhu = "AMAN";
  }

  // ===== STATUS GAS =====
  String statusGas;
  if (gasBahaya) {
    if (now - lastGasBeep >= gasBeepInterval) {
      lastGasBeep = now;
      tone(BUZZER_GAS, 1200); // nada lebih rendah
      delay(80);              // bunyi pendek
      noTone(BUZZER_GAS);
    }
    statusGas = "BAHAYA";
    Serial.println("⚠️ GAS BAHAYA");
  } else {
    noTone(BUZZER_GAS);
    statusGas = "AMAN";
  }

  if (!suhuBahaya && !gasBahaya) {
    Serial.println("Kondisi Aman");
  }

  // ===== KIRIM KE LARAVEL =====
  if (WiFi.status() == WL_CONNECTED) {
    HTTPClient http;
    WiFiClient client;

    http.begin(client, serverUrl);
    http.addHeader("Content-Type", "application/json");

    String jsonData = "{";
    jsonData += "\"suhu\":" + String(suhu) + ",";
    jsonData += "\"kelembapan\":" + String(kelembapan) + ",";
    jsonData += "\"gas_analog\":" + String(gasValue) + ",";
    jsonData += "\"status_suhu\":\"" + statusSuhu + "\",";
    jsonData += "\"status_gas\":\"" + statusGas + "\"";
    jsonData += "}";

    int httpResponseCode = http.POST(jsonData);
    Serial.print("HTTP Response: ");
    Serial.println(httpResponseCode);

    http.end();
  } else {
    Serial.println("WiFi terputus!");
  }

  Serial.println("----------------------------");
  delay(2000);
}
